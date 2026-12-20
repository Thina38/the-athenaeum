<?php
declare(strict_types=1);

const HOLD_DAYS = 3;
const LOAN_DAYS = 14;

function deskQuery(PDO $db, string $sql, array $params = []): PDOStatement
{
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function deskId(string $field): int
{
    $id = filter_var($_POST[$field] ?? null, FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 4294967295]]);
    if (!$id) {
        throw new DomainException('Choose a valid record.');
    }
    return $id;
}

function changeCirculation(PDO $db, string $action, array $user): string
{
    $staff = $user['role'] === 'librarian';
    $allowed = $staff ? ['add','edit','deactivate','activate','issue','fulfil','cancel','return']
                      : ['reserve','cancel'];
    if (!in_array($action, $allowed, true)) {
        throw new DomainException('This action is unavailable.');
    }

    $db->beginTransaction();
    try {
        $message = updateCopy($db, $action, $user, $staff);
        $db->commit();
        return $message;
    } catch (Throwable $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $e;
    }
}

function updateCopy(PDO $db, string $action, array $user, bool $staff): string
{
    if ($action === 'add') {
        return saveBook($db, null);
    }

    // Every circulation writer locks the same physical copy first, then reads
    // current rows under lock. A waiting request sees the previous commit.
    $id = deskId('book_id');
    $book = deskQuery($db, 'SELECT is_active FROM books WHERE book_id=? FOR UPDATE', [$id])->fetch();
    if (!$book) {
        throw new DomainException('Book not found.');
    }
    if ($action === 'edit') {
        return saveBook($db, $id);
    }

    deskQuery($db, "UPDATE reservations SET status='expired', closed_at=expires_at
        WHERE book_id=? AND status='active' AND expires_at<=NOW()", [$id]);
    $hold = deskQuery($db, "SELECT reservation_id,user_id FROM reservations
        WHERE book_id=? AND status='active' FOR UPDATE", [$id])->fetch();
    $loan = deskQuery($db, 'SELECT loan_id FROM loans WHERE book_id=? AND returned_at IS NULL FOR UPDATE',
        [$id])->fetchColumn();
    $actor = $user['user_id'];

    if ($action === 'return') {
        if (!$loan || (int)$loan !== deskId('loan_id')) {
            throw new DomainException('This loan is no longer open.');
        }
        deskQuery($db, 'UPDATE loans SET returned_at=NOW(),returned_by=? WHERE loan_id=?', [$actor,$loan]);
        return 'Return recorded.';
    }
    if ($action === 'cancel' || $action === 'fulfil') {
        if (!$hold || (int)$hold['reservation_id'] !== deskId('reservation_id')
            || (!$staff && (int)$hold['user_id'] !== $actor)) {
            throw new DomainException('This reservation cannot be processed.');
        }
        if ($action === 'cancel') {
            deskQuery($db, "UPDATE reservations SET status='cancelled',closed_at=NOW() WHERE reservation_id=?",
                [$hold['reservation_id']]);
            return 'Reservation cancelled.';
        }
    }

    if ($loan || ($hold && $action !== 'fulfil')) {
        throw new DomainException('This copy is already reserved or on loan.');
    }
    if ($action === 'activate' || $action === 'deactivate') {
        $active = $action === 'activate' ? 1 : 0;
        deskQuery($db, 'UPDATE books SET is_active=? WHERE book_id=?', [$active,$id]);
        return $active ? 'Copy reactivated.' : 'Copy deactivated. Its history is preserved.';
    }
    if (!$book['is_active']) {
        throw new DomainException('This copy is inactive.');
    }

    $member = match ($action) {
        'reserve' => $actor,
        'fulfil' => (int)$hold['user_id'],
        'issue' => deskId('user_id'),
    };
    $eligible = deskQuery($db, "SELECT u.user_id FROM users u JOIN roles r ON r.role_id=u.role_id
        WHERE u.user_id=? AND u.is_active=1 AND r.role_name='member' FOR SHARE", [$member])->fetchColumn();
    if (!$eligible) {
        throw new DomainException('Choose an active library member.');
    }

    if ($action === 'reserve') {
        deskQuery($db, 'INSERT INTO reservations (user_id,book_id,reserved_at,expires_at)
            VALUES (?,?,NOW(),DATE_ADD(NOW(),INTERVAL '.HOLD_DAYS.' DAY))', [$member,$id]);
        return 'Reservation confirmed. Collect your book before the expiry shown below.';
    }

    $reservation = $hold['reservation_id'] ?? null;
    if ($reservation) {
        $changed = deskQuery($db, "UPDATE reservations SET status='fulfilled',closed_at=NOW()
            WHERE reservation_id=? AND expires_at>NOW()", [$reservation]);
        if (!$changed->rowCount()) {
            throw new DomainException('The reservation has expired.');
        }
    }
    deskQuery($db, 'INSERT INTO loans (user_id,book_id,reservation_id,issued_by,borrowed_at,due_at)
        VALUES (?,?,?,?,NOW(),DATE_ADD(NOW(),INTERVAL '.LOAN_DAYS.' DAY))', [$member,$id,$reservation,$actor]);
    return 'Book issued. See Loans for the due date.';
}

function coverFiles(): array
{
    $files = [];
    foreach (new DirectoryIterator(__DIR__.'/../assets/images/books') as $entry) {
        if ($entry->isFile() && in_array(strtolower($entry->getExtension()),
            ['jpg', 'jpeg', 'png', 'webp', 'svg'], true)) {
            $files[] = $entry->getFilename();
        }
    }
    sort($files, SORT_NATURAL | SORT_FLAG_CASE);
    return $files;
}

function saveBook(PDO $db, ?int $id): string
{
    $values = [];
    foreach (['title'=>255,'author'=>255,'language'=>50,'format'=>50,'publisher'=>150,
              'isbn'=>20,'description'=>12000,'image'=>255] as $key=>$limit) {
        $value = $_POST[$key] ?? '';
        if (!is_string($value) || !mb_check_encoding($value,'UTF-8') || mb_strlen($value)>$limit
            || (trim($value)==='' && !in_array($key,['publisher','isbn','description'],true))) {
            throw new DomainException('Check the '.$key.' field.');
        }
        $values[$key] = trim($value) === '' ? null : trim($value);
    }
    if (!in_array($values['image'], coverFiles(), true)) {
        throw new DomainException('Choose an existing cover.');
    }
    foreach (['pages'=>4294967295,'publication_year'=>9999] as $key=>$max) {
        $values[$key] = ($_POST[$key] ?? '') === '' ? null : deskId($key);
        if ($values[$key]>$max) {
            throw new DomainException('Check the publication year or page count.');
        }
    }
    $values['category_id'] = deskId('category_id');
    if (!deskQuery($db,'SELECT category_id FROM categories WHERE category_id=?',[$values['category_id']])->fetchColumn()) {
        throw new DomainException('Choose a valid category.');
    }
    $values['featured'] = ($_POST['featured'] ?? '') === '1' ? 1 : 0;
    // Column names come exclusively from the fixed field list above.
    $fields = implode(', ',array_map(fn($key)=>"$key = :$key",array_keys($values)));
    if ($id === null) {
        deskQuery($db,"INSERT INTO books SET $fields",$values);
        return 'Book added to the catalogue.';
    }
    deskQuery($db,"UPDATE books SET $fields WHERE book_id=:id",$values+['id'=>$id]);
    return 'Book details updated.';
}
