<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Удаление курса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    verifyCsrf();
    $del = (int)$_POST['delete_id'];
    getDB()->prepare("DELETE FROM courses WHERE id = ?")->execute([$del]);
    setFlash('success', 'Курс удалён.');
    header('Location: ' . BASE_URL . '/admin/courses.php'); exit;
}

// Изменение статуса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_id'])) {
    verifyCsrf();
    $cid    = (int)$_POST['toggle_id'];
    $db     = getDB();
    $row    = $db->prepare("SELECT status FROM courses WHERE id = ?"); $row->execute([$cid]); $cur = $row->fetch();
    $newSt  = match($cur['status'] ?? '') { 'active' => 'closed', 'closed' => 'active', default => 'active' };
    $db->prepare("UPDATE courses SET status = ? WHERE id = ?")->execute([$newSt, $cid]);
    setFlash('success', 'Статус курса обновлён.');
    header('Location: ' . BASE_URL . '/admin/courses.php'); exit;
}

$pageTitle  = 'Управление курсами';
$activeMenu = 'courses';
require_once __DIR__ . '/../includes/admin_layout.php';

$db     = getDB();
$filter = trim($_GET['status'] ?? '');
$search = trim($_GET['q']      ?? '');

$where  = ['1=1'];
$params = [];
if ($filter) { $where[] = 'c.status = ?'; $params[] = $filter; }
if ($search) { $where[] = '(c.title LIKE ? OR c.short_description LIKE ?)'; $params[] = "%{$search}%"; $params[] = "%{$search}%"; }

$stmt = $db->prepare("
    SELECT c.*, u.name AS creator_name,
           (SELECT COUNT(*) FROM course_applications WHERE course_id=c.id) AS apps_count
    FROM courses c LEFT JOIN users u ON c.created_by = u.id
    WHERE " . implode(' AND ', $where) . "
    ORDER BY c.created_at DESC
");
$stmt->execute($params);
$courses = $stmt->fetchAll();
$emojis  = ['🧘','🌿','💛','🧠','🌟','💜','🎯','🔮','🌸','🦋'];
?>

<?= renderFlash() ?>

<div class="section-bar" style="margin-bottom:1.5rem;">
  <div>
    <div class="page-title">Курсы</div>
  </div>
  <a href="<?= BASE_URL ?>/admin/course_edit.php" class="btn btn-primary">+ Добавить курс</a>
</div>

<!-- Фильтры -->
<form method="GET" style="display:flex;gap:.75rem;margin-bottom:1.75rem;flex-wrap:wrap;">
  <input class="form-control" type="search" name="q"
         value="<?= e($search) ?>" placeholder="Поиск..." style="max-width:280px;">
  <select class="form-control" name="status" style="max-width:180px;" onchange="this.form.submit()">
    <option value="">Все статусы</option>
    <option value="active"  <?= $filter==='active'  ? 'selected' : '' ?>>Активен</option>
    <option value="closed"  <?= $filter==='closed'  ? 'selected' : '' ?>>Закрыт</option>
    <option value="draft"   <?= $filter==='draft'   ? 'selected' : '' ?>>Черновик</option>
  </select>
  <?php if ($filter||$search): ?><a href="<?= BASE_URL ?>/admin/courses.php" class="btn btn-ghost btn-sm">Сбросить</a><?php endif; ?>
</form>

<?php if ($courses): ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Курс</th>
          <th>Уровень</th>
          <th>Цена</th>
          <th>Статус</th>
          <th>Заявок</th>
          <th>Создан</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($courses as $i => $c): ?>
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:.75rem;">
                <div style="width:36px;height:36px;background:var(--primary-bg);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:1.125rem;flex-shrink:0;">
                  <?= $emojis[$i % count($emojis)] ?>
                </div>
                <div>
                  <p style="font-weight:600;color:var(--gray-900);font-size:.9375rem;"><?= e($c['title']) ?></p>
                  <p class="text-muted text-small"><?= e($c['creator_name'] ?? '—') ?></p>
                </div>
              </div>
            </td>
            <td><span class="badge badge-gray"><?= e(levelLabel($c['level'])) ?></span></td>
            <td style="font-weight:600;"><?= formatPrice((float)$c['price']) ?></td>
            <td>
              <?php $st = $c['status']; ?>
              <span class="badge <?= $st==='active' ? 'badge-green' : ($st==='closed' ? 'badge-red' : 'badge-gray') ?>">
                <?= e(courseStatusLabel($st)) ?>
              </span>
            </td>
            <td style="text-align:center;"><?= (int)$c['apps_count'] ?></td>
            <td class="text-muted text-small"><?= formatDate($c['created_at']) ?></td>
            <td>
              <div class="td-actions">
                <a href="<?= BASE_URL ?>/admin/course_edit.php?id=<?= $c['id'] ?>"
                   class="btn btn-ghost btn-sm">Ред.</a>
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                  <input type="hidden" name="toggle_id" value="<?= $c['id'] ?>">
                  <button type="submit" class="btn btn-ghost btn-sm">
                    <?= $c['status'] === 'active' ? 'Закрыть' : 'Открыть' ?>
                  </button>
                </form>
                <form method="POST" style="display:inline;"
                      onsubmit="return confirm('Удалить курс «<?= e($c['title']) ?>»? Все заявки будут удалены!')">
                  <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                  <input type="hidden" name="delete_id" value="<?= $c['id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php else: ?>
  <div class="empty-state">
    <div class="empty-icon">📚</div>
    <h3>Курсов нет</h3>
    <p>Создайте первый курс, чтобы начать принимать студентов.</p>
    <a href="<?= BASE_URL ?>/admin/course_edit.php" class="btn btn-primary btn-sm" style="margin-top:1rem;">Создать курс</a>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin_end.php'; ?>
