<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle  = 'Заявки на курсы';
$activeMenu = 'applications';
require_once __DIR__ . '/../includes/admin_layout.php';

$db      = getDB();
$filter  = trim($_GET['status'] ?? '');
$search  = trim($_GET['q']      ?? '');
$perPage = 20;
$page    = max(1, (int)($_GET['page'] ?? 1));

$where  = ['1=1'];
$params = [];
if ($filter) { $where[] = 's.slug = ?'; $params[] = $filter; }
if ($search) { $where[] = '(u.name LIKE ? OR u.email LIKE ? OR c.title LIKE ?)'; $params[] = "%{$search}%"; $params[] = "%{$search}%"; $params[] = "%{$search}%"; }

$countStmt = $db->prepare("
    SELECT COUNT(*) FROM course_applications ca
    JOIN users u ON ca.user_id=u.id
    JOIN courses c ON ca.course_id=c.id
    JOIN application_statuses s ON ca.status_id=s.id
    WHERE " . implode(' AND ', $where));
$countStmt->execute($params);
$pag = paginate((int)$countStmt->fetchColumn(), $perPage, $page);

$stmt = $db->prepare("
    SELECT ca.id, ca.created_at, ca.updated_at, ca.payment_request,
           u.name AS user_name, u.email AS user_email,
           c.title AS course_title, c.price,
           s.name AS status_name, s.color AS status_color, s.slug AS status_slug
    FROM course_applications ca
    JOIN users u ON ca.user_id=u.id
    JOIN courses c ON ca.course_id=c.id
    JOIN application_statuses s ON ca.status_id=s.id
    WHERE " . implode(' AND ', $where) . "
    ORDER BY ca.created_at DESC
    LIMIT {$perPage} OFFSET {$pag['offset']}
");
$stmt->execute($params);
$apps = $stmt->fetchAll();

$statuses = $db->query("SELECT * FROM application_statuses ORDER BY id")->fetchAll();
?>

<?= renderFlash() ?>

<div class="page-title">Заявки на курсы</div>
<p class="page-sub">Управление заявлениями студентов на прохождение курсов</p>

<!-- Фильтры -->
<div style="display:flex;gap:.75rem;margin-bottom:1.75rem;flex-wrap:wrap;align-items:center;">
  <form method="GET" style="display:flex;gap:.75rem;flex:1;min-width:0;flex-wrap:wrap;">
    <input class="form-control" type="search" name="q" value="<?= e($search) ?>"
           placeholder="Поиск по студенту, курсу..." style="max-width:280px;">
    <?php if ($filter): ?><input type="hidden" name="status" value="<?= e($filter) ?>"><?php endif; ?>
    <button type="submit" class="btn btn-ghost btn-sm">Найти</button>
    <?php if ($filter||$search): ?><a href="<?= BASE_URL ?>/admin/applications.php" class="btn btn-ghost btn-sm">Сбросить</a><?php endif; ?>
  </form>
</div>

<div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1.5rem;">
  <a href="<?= BASE_URL ?>/admin/applications.php<?= $search?"?q={$search}":'' ?>"
     class="badge <?= !$filter ? 'badge-purple' : 'badge-gray' ?>" style="padding:.4rem .9rem;text-decoration:none;">
    Все (<?= $pag['total'] ?>)
  </a>
  <?php foreach ($statuses as $st): ?>
    <a href="?status=<?= e($st['slug']) ?><?= $search?"&q={$search}":'' ?>"
       class="badge" style="padding:.4rem .9rem;text-decoration:none;
              color:<?= $filter===$st['slug'] ? '#fff' : e($st['color']) ?>;
              background:<?= $filter===$st['slug'] ? e($st['color']) : e($st['color']).'1A' ?>;">
      <?= e($st['name']) ?>
    </a>
  <?php endforeach; ?>
</div>

<?php if ($apps): ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Студент</th>
          <th>Курс</th>
          <th>Стоимость</th>
          <th>Статус</th>
          <th>Оплата?</th>
          <th>Дата</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($apps as $app): ?>
          <tr>
            <td class="text-muted text-small"><?= $app['id'] ?></td>
            <td>
              <p style="font-weight:600;font-size:.9375rem;"><?= e($app['user_name']) ?></p>
              <p class="text-muted text-small"><?= e($app['user_email']) ?></p>
            </td>
            <td style="max-width:200px;">
              <p style="font-size:.9375rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($app['course_title']) ?></p>
            </td>
            <td style="font-weight:600;"><?= formatPrice((float)$app['price']) ?></td>
            <td><span class="badge" style="color:<?= e($app['status_color']) ?>;background:<?= e($app['status_color']) ?>1A;"><?= e($app['status_name']) ?></span></td>
            <td><?= $app['payment_request'] ? '<span class="badge badge-yellow">Да</span>' : '—' ?></td>
            <td class="text-muted text-small"><?= timeAgo($app['created_at']) ?></td>
            <td>
              <a href="<?= BASE_URL ?>/admin/application.php?id=<?= $app['id'] ?>" class="btn btn-primary btn-sm">Открыть</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Пагинация -->
  <?php if ($pag['pages'] > 1): ?>
    <div class="pagination">
      <?php if ($pag['current'] > 1): ?>
        <a href="?page=<?= $pag['current']-1 ?><?= $filter?"&status={$filter}":'' ?><?= $search?"&q={$search}":'' ?>" class="page-btn">←</a>
      <?php endif; ?>
      <?php for ($p = 1; $p <= $pag['pages']; $p++): ?>
        <a href="?page=<?= $p ?><?= $filter?"&status={$filter}":'' ?><?= $search?"&q={$search}":'' ?>"
           class="page-btn <?= $p===$pag['current']?'active':'' ?>"><?= $p ?></a>
      <?php endfor; ?>
      <?php if ($pag['current'] < $pag['pages']): ?>
        <a href="?page=<?= $pag['current']+1 ?><?= $filter?"&status={$filter}":'' ?><?= $search?"&q={$search}":'' ?>" class="page-btn">→</a>
      <?php endif; ?>
    </div>
  <?php endif; ?>

<?php else: ?>
  <div class="empty-state">
    <div class="empty-icon">📋</div>
    <h3>Заявок не найдено</h3>
    <?php if ($filter||$search): ?><p>Попробуйте изменить фильтры.</p><?php else: ?><p>Студенты ещё не подавали заявлений.</p><?php endif; ?>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin_end.php'; ?>
