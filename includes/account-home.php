<?php
declare(strict_types=1);

if (!function_exists('currentUser') || !currentUser()) {
    http_response_code(404);
    exit;
}
require_once __DIR__.'/circulation.php';
require_once __DIR__.'/book-repository.php';
header('Cache-Control: no-store');
$user = currentUser();
$staff = $user['role'] === 'librarian';
$tabs = $staff ? ['overview'=>'Overview','books'=>'Books','members'=>'Members',
    'reservations'=>'Reservations','loans'=>'Loans'] : ['overview'=>'My account','history'=>'History'];
$view = is_string($_GET['view'] ?? null) && isset($tabs[$_GET['view']]) ? $_GET['view'] : 'overview';
$base = accountUrl().'?view='.$view;
$pageTitle = accountLabel().' | The Athenæum';
$isDashboard = true;

function deskEscape(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function deskFields(string $action, int $book = 0): void
{
    echo '<input type="hidden" name="csrf" value="'.deskEscape($_SESSION['csrf']).'">
          <input type="hidden" name="action" value="'.deskEscape($action).'">
          <input type="hidden" name="book_id" value="'.$book.'">';
}

function deskButton(string $action, string $label, int $book, int $record = 0): void
{
    $confirm = in_array($action, ['cancel','deactivate','return','fulfil'], true);
    if ($confirm) {
        echo '<details><summary>'.deskEscape($label).'</summary>';
    }
    echo '<form method="post">';
    deskFields($action,$book);
    if ($record) {
        $key = $action === 'return' ? 'loan_id' : 'reservation_id';
        echo '<input type="hidden" name="'.$key.'" value="'.$record.'">';
    }
    echo '<button class="btn btn-primary">'.($confirm ? 'Confirm · ' : '').deskEscape($label).'</button></form>';
    if ($confirm) {
        echo '</details>';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkFormToken();
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    try {
        $_SESSION['desk_flash'] = ['status',changeCirculation(getPDO(),$action,$user)];
    } catch (DomainException $e) {
        $_SESSION['desk_flash'] = ['alert',$e->getMessage()];
    } catch (Throwable $e) {
        error_log('Circulation operation failed: '.(int)$e->getCode());
        $_SESSION['desk_flash'] = ['alert','Unable to save this change. Check availability or contact the library.'];
    }
    if (isset($_SESSION['desk_flash']) && $_SESSION['desk_flash'][0]==='alert'
        && $staff && in_array($action,['add','edit'],true)) {
        $draft = array_intersect_key($_POST,array_flip(['book_id','title','author','category_id','language',
            'format','publisher','isbn','description','image','pages','publication_year','featured']));
        $_SESSION['desk_draft'] = array_filter($draft,fn($v)=>is_string($v) && strlen($v)<=48000);
        $base = accountUrl().'?view=books&edit='.(int)($_SESSION['desk_draft']['book_id'] ?? 0);
    }
    header('Location: '.$base,true,303);
    exit;
}
$flash = $_SESSION['desk_flash'] ?? null;
$draft = $_SESSION['desk_draft'] ?? null;
unset($_SESSION['desk_flash'],$_SESSION['desk_draft']);
$search = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']),0,120) : '';
$pattern = '%'.strtr($search,['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
$memberFrom = " FROM users u JOIN roles r ON r.role_id=u.role_id WHERE r.role_name='member'";
$names = "u.user_id,u.first_name,u.last_name,u.email,u.username,u.is_active,u.created_at";
$filter = $staff ? '' : ' AND t.user_id=?';
$args = $staff ? [] : [$user['user_id']];
$activity = [];
if (!$staff || $view==='reservations') {
    $activity['Reservations'] = runBookQuery("SELECT t.reservation_id AS record_id,t.book_id,b.title,
        u.user_id,u.first_name,u.last_name,t.reserved_at AS started,t.expires_at AS deadline,t.closed_at AS closed,
        CASE WHEN t.status='active' AND t.expires_at<=NOW() THEN 'expired' ELSE t.status END AS state
        FROM reservations t JOIN books b ON b.book_id=t.book_id JOIN users u ON u.user_id=t.user_id
        WHERE 1=1 $filter ORDER BY started DESC",$args);
}
if (!$staff || $view==='loans') {
    $activity['Loans'] = runBookQuery("SELECT t.loan_id AS record_id,t.book_id,b.title,
        u.user_id,u.first_name,u.last_name,t.borrowed_at AS started,t.due_at AS deadline,t.returned_at AS closed,
        CASE WHEN t.returned_at IS NOT NULL THEN 'returned' WHEN t.due_at<NOW() THEN 'overdue' ELSE 'active' END AS state
        FROM loans t JOIN books b ON b.book_id=t.book_id JOIN users u ON u.user_id=t.user_id
        WHERE 1=1 $filter ORDER BY deadline ASC",$args);
}
?>
<!DOCTYPE html>
<html lang="en">
<?php require __DIR__.'/head.php'; ?>
<body>
<?php require __DIR__.'/header.php'; ?>
<main id="main-content" class="container account-home desk" tabindex="-1">
    <div class="desk-heading">
        <div><h1><?= accountLabel() ?></h1>
            <p>Welcome, <?= deskEscape($user['first_name']) ?>.</p></div>
        <a class="btn btn-primary" href="/catalogue.php"><i data-lucide="book-open" aria-hidden="true"></i>Browse catalogue</a>
    </div>
    <nav aria-label="Account sections" class="desk-nav">
        <?php foreach ($tabs as $slug=>$label): ?>
            <a href="<?= accountUrl() ?>?view=<?= $slug ?>" <?= $view===$slug ? 'aria-current="page"' : '' ?>><?= $label ?></a>
        <?php endforeach; ?>
    </nav>
    <?php if ($flash): ?>
        <p class="desk-notice" role="<?= deskEscape($flash[0]) ?>"><?= deskEscape($flash[1]) ?></p>
    <?php endif; ?>
    <?php if ($staff): ?>
        <?php require __DIR__.'/librarian.php'; ?>
    <?php elseif ($view==='overview'):
        $profile = runBookQuery("SELECT $names $memberFrom AND u.user_id=?", $args)[0]; ?>
        <section class="desk-panel">
            <h2>Account information</h2>
            <dl class="desk-grid">
            <?php foreach (['Member ID'=>$profile['user_id'],'Name'=>$profile['first_name'].' '.$profile['last_name'],
                'Username'=>$profile['username'],'Email'=>$profile['email'],'Member since'=>substr($profile['created_at'],0,10)] as $key=>$value): ?>
                <div><dt><?= $key ?></dt><dd><?= deskEscape($value) ?></dd></div>
            <?php endforeach; ?>
            </dl>
        </section>
    <?php endif; ?>
    <?php foreach ($activity as $kind=>$records):
        $loans = $kind==='Loans';
        foreach ($staff ? [false,true] : [$view==='history'] as $history):
            $rows = array_filter($records,fn($r)=>in_array($r['state'],['active','overdue'],true)!==$history);
            $heading = $history ? ($loans ? 'Borrowing history' : 'Reservation history')
                                : ($loans ? 'Current loans' : 'Active reservations'); ?>
        <section class="desk-panel">
            <h2><?= $heading ?> (<?= count($rows) ?>)</h2>
            <?php if (!$rows): ?>
                <p>No <?= strtolower($heading) ?> yet.</p>
            <?php endif; ?>
            <?php foreach ($rows as $item): $copy=(int)$item['book_id']; $record=(int)$item['record_id']; ?>
            <article class="desk-row">
                <div>
                    <h3><?php if (!$history): ?><a href="/book.php?id=<?= $copy ?>"><?php endif; ?>
                    <?= deskEscape($item['title']) ?><?php if (!$history): ?></a><?php endif; ?></h3>
                    <small>Copy #<?= $copy ?> · <?= $loans ? 'Loan' : 'Reservation' ?> #<?= $record ?></small>
                    <?php if ($staff): ?><div>Member #<?= (int)$item['user_id'] ?> · <?= deskEscape($item['first_name'].' '.$item['last_name']) ?></div><?php endif; ?>
                </div>
                <div>
                    <strong class="<?= $item['state']==='overdue' ? 'desk-late' : '' ?>"><?= deskEscape(ucfirst($item['state'])) ?></strong>
                    <div><?= $loans ? 'Borrowed' : 'Reserved' ?> <?= deskEscape(substr($item['started'],0,16)) ?></div>
                    <div><?= $loans ? 'Due' : 'Expiry' ?> <?= deskEscape(substr($item['deadline'],0,16)) ?></div>
                    <?php if ($item['closed']): ?><div>Closed <?= deskEscape(substr($item['closed'],0,16)) ?></div><?php endif; ?>
                </div>
                <div class="desk-actions">
                    <?php
                    if (!$history && !$loans) {
                        if ($staff) deskButton('fulfil','Issue book',$copy,$record);
                        deskButton('cancel','Cancel reservation',$copy,$record);
                    } elseif (!$history && $staff) {
                        deskButton('return','Record return',$copy,$record);
                    }
                    ?>
                </div>
            </article>
            <?php endforeach; ?>
        </section>
    <?php endforeach; endforeach; ?>
</main>
<?php require __DIR__.'/footer.php'; ?>
</body>
</html>
