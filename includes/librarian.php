<?php
if (!function_exists('requireRole')) {
    http_response_code(404);
    exit;
}
requireRole('librarian');

if ($view === 'overview'):
    $counts = runBookQuery("SELECT
        (SELECT COUNT(*) FROM books WHERE is_active=1) AS books,
        (SELECT COUNT(*) $memberFrom AND u.is_active=1) AS members,
        (SELECT COUNT(*) FROM reservations WHERE status='active' AND expires_at>NOW()) AS reservations,
        (SELECT COUNT(*) FROM loans WHERE returned_at IS NULL) AS loans,
        (SELECT COUNT(*) FROM loans WHERE returned_at IS NULL AND due_at<NOW()) AS overdue")[0];
?>
    <section class="desk-panel">
        <h2>Library overview</h2>
        <div class="desk-stats">
        <?php foreach (['books'=>'Active copies','members'=>'Active members','reservations'=>'Active reservations',
            'loans'=>'Open loans','overdue'=>'Overdue loans'] as $key=>$label): ?>
            <a href="?view=<?= $key==='overdue' ? 'loans' : $key ?>">
                <?= $label ?><strong><?= (int)$counts[$key] ?></strong>
            </a>
        <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($view==='loans' || $view==='overview'):
    $available = runBookQuery(getBookSelectSQL().' HAVING is_available=1 ORDER BY b.title');
    $borrowers = runBookQuery("SELECT $names $memberFrom AND u.is_active=1 ORDER BY u.last_name,u.first_name"); ?>
    <section class="desk-panel">
        <h2>Issue a book</h2>
        <p>Loans run for <?= LOAN_DAYS ?> days. For a reserved copy, use <a href="?view=reservations">Reservations</a>.</p>
        <?php if ($available && $borrowers): ?>
        <form method="post" class="desk-form">
            <input type="hidden" name="csrf" value="<?= deskEscape($_SESSION['csrf']) ?>">
            <input type="hidden" name="action" value="issue">
            <label>Available copy
                <select name="book_id" required><option value="">Choose a book</option>
                <?php foreach ($available as $copy): ?>
                    <option value="<?= (int)$copy['id'] ?>"><?= deskEscape($copy['title'].' · #'.$copy['id']) ?></option>
                <?php endforeach; ?>
                </select>
            </label>
            <label>Member
                <select name="user_id" required><option value="">Choose a member</option>
                <?php foreach ($borrowers as $person): ?>
                    <option value="<?= (int)$person['user_id'] ?>"><?= deskEscape($person['last_name'].', '.$person['first_name'].' · #'.$person['user_id']) ?></option>
                <?php endforeach; ?>
                </select>
            </label>
            <button class="btn btn-primary">Issue book</button>
        </form>
        <?php else: ?><p>An available copy and an active member are required.</p><?php endif; ?>
    </section>
<?php endif; ?>

<?php if ($view==='books' || $view==='members'): ?>
    <section class="desk-panel">
        <div class="desk-heading">
            <h2><?= $tabs[$view] ?></h2>
            <?php if ($view==='books'): ?><a href="?view=books&amp;edit=0#editor" class="btn btn-primary">Add book</a><?php endif; ?>
        </div>
        <form method="get" class="desk-search">
            <input type="hidden" name="view" value="<?= $view ?>">
            <label>Search by <?= $view==='books' ? 'title, author, ISBN or copy ID' : 'name, username, email or member ID' ?>
                <input type="search" name="q" maxlength="120" value="<?= deskEscape($search) ?>">
            </label>
            <button class="btn btn-outline">Search</button>
            <?php if ($search!==''): ?><a href="?view=<?= $view ?>">Clear</a><?php endif; ?>
        </form>
    </section>
<?php endif; ?>

<?php if ($view==='members'):
    $people = runBookQuery("SELECT $names,
        (SELECT COUNT(*) FROM loans l WHERE l.user_id=u.user_id AND returned_at IS NULL) AS borrowed,
        (SELECT COUNT(*) FROM reservations r WHERE r.user_id=u.user_id AND status='active' AND expires_at>NOW()) AS held
        $memberFrom AND (CONCAT_WS(' ',u.first_name,u.last_name,u.username,u.email) LIKE ? ESCAPE '!' OR u.user_id=?)
        ORDER BY u.last_name,u.first_name",[$pattern,ctype_digit($search)?(int)$search:0]); ?>
    <section class="desk-panel">
        <h2>Member records (<?= count($people) ?>)</h2>
        <?php if (!$people): ?><p>No members found.</p><?php endif; ?>
        <?php foreach ($people as $person): ?>
        <article class="desk-row">
            <div><h3><?= deskEscape($person['first_name'].' '.$person['last_name']) ?></h3>
                #<?= (int)$person['user_id'] ?> · <?= deskEscape($person['username']) ?></div>
            <div><?= deskEscape($person['email']) ?><br>Joined <?= deskEscape(substr($person['created_at'],0,10)) ?></div>
            <div><?= $person['is_active'] ? 'Active' : 'Inactive' ?><br>
                <?= (int)$person['borrowed'] ?> loans · <?= (int)$person['held'] ?> reservations</div>
        </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php if ($view==='books'):
    $edit = filter_input(INPUT_GET,'edit',FILTER_VALIDATE_INT,['options'=>['min_range'=>0]]);
    if (is_int($edit)):
        $book = $edit ? (runBookQuery('SELECT * FROM books WHERE book_id=?',[$edit])[0] ?? null)
                      : ['language'=>'English','format'=>'Book','image'=>'cover-placeholder.svg'];
        if ($book !== null):
            if ($draft !== null) $book = $draft + ['featured'=>0] + $book;
?>
    <section class="desk-panel" id="editor">
        <h2><?= $edit ? 'Edit copy #'.$edit : 'Add a physical copy' ?></h2>
        <form method="post" class="desk-form">
            <?php deskFields($edit ? 'edit' : 'add',$edit); ?>
            <?php foreach (['title'=>255,'author'=>255,'language'=>50,'format'=>50,'publisher'=>150,'isbn'=>20,
                'publication_year'=>9999,'pages'=>4294967295] as $key=>$limit):
                $required = in_array($key,['title','author','language','format'],true); ?>
                <label><?= $key==='isbn' ? 'ISBN' : ucfirst(str_replace('_',' ',$key)) ?><?= $required ? ' *' : '' ?>
                    <input name="<?= $key ?>" value="<?= deskEscape($book[$key] ?? '') ?>"
                        <?= $limit>255 ? 'type="number" min="1" max="'.$limit.'"' : 'maxlength="'.$limit.'"' ?>
                        <?= $required ? 'required' : '' ?>>
                </label>
            <?php endforeach; ?>
            <label>Category *
                <select name="category_id" required><option value="">Choose category</option>
                <?php foreach (runBookQuery('SELECT category_id,category_name FROM categories ORDER BY category_name') as $category): ?>
                    <option value="<?= (int)$category['category_id'] ?>" <?= (int)($book['category_id'] ?? 0)===(int)$category['category_id'] ? 'selected' : '' ?>><?= deskEscape($category['category_name']) ?></option>
                <?php endforeach; ?>
                </select>
            </label>
            <label>Cover *
                <select name="image" required>
                <?php foreach (coverFiles() as $file): ?>
                    <option value="<?= deskEscape($file) ?>" <?= ($book['image'] ?? '')===$file ? 'selected' : '' ?>><?= deskEscape($file==='cover-placeholder.svg' ? 'Library cover' : $file) ?></option>
                <?php endforeach; ?>
                </select>
            </label>
            <label class="desk-wide">Description
                <textarea name="description" rows="4" maxlength="12000"><?= deskEscape($book['description'] ?? '') ?></textarea>
            </label>
            <label><input type="checkbox" name="featured" value="1" <?= !empty($book['featured'])?'checked':'' ?>> Feature on homepage</label>
            <div class="desk-actions"><button class="btn btn-primary">Save book</button><a href="?view=books">Cancel</a></div>
        </form>
    </section>
    <?php else: ?><p role="alert">Book not found.</p><?php endif; endif;
    $copies = runBookQuery("SELECT book_id,title,author,is_active,isbn FROM books
        WHERE CONCAT_WS(' ',title,author,isbn) LIKE ? ESCAPE '!' OR book_id=? ORDER BY title,book_id",
        [$pattern,ctype_digit($search)?(int)$search:0]); ?>
    <section class="desk-panel">
        <h2>Physical copies (<?= count($copies) ?>)</h2>
        <?php if (!$copies): ?><p>No books found.</p><?php endif; ?>
        <?php foreach ($copies as $copy): $id=(int)$copy['book_id']; ?>
            <article class="desk-row">
                <div><h3><?= deskEscape($copy['title']) ?></h3><?= deskEscape($copy['author']) ?></div>
                <div>Copy #<?= $id ?> · <?= $copy['is_active'] ? 'Active' : 'Inactive' ?><br><?= deskEscape($copy['isbn']) ?></div>
                <div class="desk-actions">
                    <?php if ($copy['is_active']): ?><a href="/book.php?id=<?= $id ?>">View</a><?php endif; ?>
                    <a href="?view=books&amp;edit=<?= $id ?>#editor">Edit</a>
                    <?php deskButton($copy['is_active']?'deactivate':'activate',$copy['is_active']?'Deactivate':'Reactivate',$id); ?>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
