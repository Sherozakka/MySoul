<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Смена статуса заявки
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['req_id'], $_POST['new_status'])) {
    verifyCsrf();
    $rid = (int)$_POST['req_id'];
    $ns  = in_array($_POST['new_status'], ['new','processing','completed']) ? $_POST['new_status'] : 'new';
    getDB()->prepare("UPDATE landing_requests SET status=? WHERE id=?")->execute([$ns, $rid]);
    setFlash('success', 'Статус заявки обновлён.');
    header('Location: ' . BASE_URL . '/admin/landing_requests.php' . (isset($_GET['page'])?'?page='.(int)$_GET['page']:''));
    exit;
}

$pageTitle  = 'Заявки с сайта';
$activeMenu = 'landing';
require_once __DIR__ . '/../includes/admin_layout.php';

$db      = getDB();
$filter  = trim($_GET['status'] ?? '');
$type    = trim($_GET['type']   ?? '');
$perPage = 25;
$page    = max(1, (int)($_GET['page'] ?? 1));

$where  = ['1=1'];
$params = [];
if ($filter) { $where[] = 'status=?';       $params[] = $filter; }
if ($type)   { $where[] = 'request_type=?'; $params[] = $type; }

$cntStmt = $db->prepare("SELECT COUNT(*) FROM landing_requests WHERE " . implode(' AND ', $where));
$cntStmt->execute($params);
$pag = paginate((int)$cntStmt->fetchColumn(), $perPage, $page);

$stmt = $db->prepare("
    SELECT * FROM landing_requests
    WHERE " . implode(' AND ', $where) . "
    ORDER BY created_at DESC
    LIMIT {$perPage} OFFSET {$pag['offset']}
");
$stmt->execute($params);
$requests = $stmt->fetchAll();

$countNew        = (int)$db->query("SELECT COUNT(*) FROM landing_requests WHERE status='new'")->fetchColumn();
$countProcessing = (int)$db->query("SELECT COUNT(*) FROM landing_requests WHERE status='processing'")->fetchColumn();
$countCompleted  = (int)$db->query("SELECT COUNT(*) FROM landing_requests WHERE status='completed'")->fetchColumn();
?>

<?= renderFlash() ?>

<div class="page-title">Заявки с сайта</div>
<p class="page-sub">Заявки, оставленные через формы на главной странице</p>

<!-- Сводка -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.75rem;" class="lr-stats">
  <div class="card-sm card" style="display:flex;align-items:center;gap:.875rem;">
    <div style="width:40px;height:40px;background:#FEF3C7;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.25rem;">📩</div>
    <div><div style="font-size:1.5rem;font-weight:800;"><?= $countNew ?></div><div class="text-muted text-small">Новых</div></div>
  </div>
  <div class="card-sm card" style="display:flex;align-items:center;gap:.875rem;">
    <div style="width:40px;height:40px;background:#DBEAFE;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.25rem;">⏳</div>
    <div><div style="font-size:1.5rem;font-weight:800;"><?= $countProcessing ?></div><div class="text-muted text-small">В работе</div></div>
  </div>
  <div class="card-sm card" style="display:flex;align-items:center;gap:.875rem;">
    <div style="width:40px;height:40px;background:#D1FAE5;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.25rem;">✅</div>
    <div><div style="font-size:1.5rem;font-weight:800;"><?= $countCompleted ?></div><div class="text-muted text-small">Завершено</div></div>
  </div>
</div>

<!-- Фильтры -->
<div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1.5rem;align-items:center;">
  <a href="<?= BASE_URL ?>/admin/landing_requests.php"
     class="badge <?= !$filter&&!$type ? 'badge-purple' : 'badge-gray' ?>" style="padding:.4rem .9rem;text-decoration:none;">
    Все
  </a>
  <a href="?status=new"        class="badge <?= $filter==='new'        ? 'badge-purple' : 'badge-yellow' ?>" style="padding:.4rem .9rem;text-decoration:none;">Новые</a>
  <a href="?status=processing" class="badge <?= $filter==='processing' ? 'badge-purple' : 'badge-blue'   ?>" style="padding:.4rem .9rem;text-decoration:none;">В работе</a>
  <a href="?status=completed"  class="badge <?= $filter==='completed'  ? 'badge-purple' : 'badge-green'  ?>" style="padding:.4rem .9rem;text-decoration:none;">Завершено</a>
  <span style="width:1px;height:20px;background:var(--gray-200);"></span>
  <a href="?type=consultation" class="badge <?= $type==='consultation' ? 'badge-purple' : 'badge-gray' ?>" style="padding:.4rem .9rem;text-decoration:none;">Консультации</a>
  <a href="?type=free_course"  class="badge <?= $type==='free_course'  ? 'badge-purple' : 'badge-gray' ?>" style="padding:.4rem .9rem;text-decoration:none;">Бесплатный курс</a>
</div>

<?php if ($requests): ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Имя</th>
          <th>Email</th>
          <th>Телефон</th>
          <th>Тип</th>
          <th>Дата</th>
          <th>Статус</th>
          <th>Действие</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($requests as $r): ?>
          <tr>
            <td class="text-muted text-small"><?= $r['id'] ?></td>
            <td style="font-weight:600;"><?= e($r['name']) ?></td>
            <td><a href="mailto:<?= e($r['email']) ?>" class="text-small"><?= e($r['email']) ?></a></td>
            <td class="text-small"><?= e($r['phone']) ?></td>
            <td>
              <?php if ($r['request_type'] === 'free_course'): ?>
                <span class="badge badge-purple">Бесплатный курс</span>
              <?php else: ?>
                <span class="badge badge-blue">Консультация</span>
              <?php endif; ?>
            </td>
            <td class="text-muted text-small"><?= formatDate($r['created_at'], true) ?></td>
            <td>
              <?php $sc = match($r['status']) { 'new'=>'badge-yellow','processing'=>'badge-blue','completed'=>'badge-green', default=>'badge-gray' }; ?>
              <span class="badge <?= $sc ?>"><?= e(requestStatusLabel($r['status'])) ?></span>
            </td>
            <td>
              <form method="POST" style="display:flex;gap:.375rem;">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="req_id" value="<?= $r['id'] ?>">
                <?php if ($r['status'] !== 'processing'): ?>
                  <button type="submit" name="new_status" value="processing" class="btn btn-ghost btn-sm">В работу</button>
                <?php endif; ?>
                <?php if ($r['status'] !== 'completed'): ?>
                  <button type="submit" name="new_status" value="completed" class="btn btn-ghost btn-sm">Готово</button>
                <?php endif; ?>
                <?php if ($r['status'] !== 'new'): ?>
                  <button type="submit" name="new_status" value="new" class="btn btn-ghost btn-sm">Новая</button>
                <?php endif; ?>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if ($pag['pages'] > 1): ?>
    <div class="pagination">
      <?php if ($pag['current'] > 1): ?>
        <a href="?page=<?= $pag['current']-1 ?><?= $filter?"&status={$filter}":'' ?><?= $type?"&type={$type}":'' ?>" class="page-btn">←</a>
      <?php endif; ?>
      <?php for ($p=1;$p<=$pag['pages'];$p++): ?>
        <a href="?page=<?= $p ?><?= $filter?"&status={$filter}":'' ?><?= $type?"&type={$type}":'' ?>"
           class="page-btn <?= $p===$pag['current']?'active':'' ?>"><?= $p ?></a>
      <?php endfor; ?>
      <?php if ($pag['current'] < $pag['pages']): ?>
        <a href="?page=<?= $pag['current']+1 ?><?= $filter?"&status={$filter}":'' ?><?= $type?"&type={$type}":'' ?>" class="page-btn">→</a>
      <?php endif; ?>
    </div>
  <?php endif; ?>

<?php else: ?>
  <div class="empty-state">
    <div class="empty-icon">📩</div>
    <h3>Заявок нет</h3>
    <p>Заявки с главной страницы появятся здесь, как только пользователи заполнят форму.</p>
  </div>
<?php endif; ?>

<style>
@media(max-width:768px) { .lr-stats { grid-template-columns:1fr!important; } }
</style>

<?php require_once __DIR__ . '/../includes/admin_end.php'; ?>
