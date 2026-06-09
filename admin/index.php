<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle  = 'Дашборд';
$activeMenu = 'dashboard';
require_once __DIR__ . '/../includes/admin_layout.php';

$db = getDB();

$totalCourses  = (int)$db->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$activeCourses = (int)$db->query("SELECT COUNT(*) FROM courses WHERE status='active'")->fetchColumn();
$totalUsers    = (int)$db->query("SELECT COUNT(*) FROM users WHERE role_id=1")->fetchColumn();
$totalApps     = (int)$db->query("SELECT COUNT(*) FROM course_applications")->fetchColumn();
$newApps       = (int)$db->query("SELECT COUNT(*) FROM course_applications WHERE status_id=1")->fetchColumn();
$landingNew    = (int)$db->query("SELECT COUNT(*) FROM landing_requests WHERE status='new'")->fetchColumn();

// Последние заявки на курсы
$recentApps = $db->query("
    SELECT ca.id, ca.created_at, u.name AS user_name, c.title AS course_title,
           s.name AS status_name, s.color AS status_color
    FROM course_applications ca
    JOIN users u ON ca.user_id = u.id
    JOIN courses c ON ca.course_id = c.id
    JOIN application_statuses s ON ca.status_id = s.id
    ORDER BY ca.created_at DESC LIMIT 6
")->fetchAll();

// Последние заявки с сайта
$recentLanding = $db->query("
    SELECT * FROM landing_requests ORDER BY created_at DESC LIMIT 5
")->fetchAll();
?>

<?= renderFlash() ?>

<div class="page-title">Панель управления</div>
<p class="page-sub">Общая сводка по платформе MySoul</p>

<!-- Статистика -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem;margin-bottom:2rem;" class="admin-stats">
  <div class="stat-card">
    <div class="stat-card-icon purple">
      <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
    </div>
    <div>
      <div class="stat-card-num"><?= $activeCourses ?> / <?= $totalCourses ?></div>
      <div class="stat-card-lbl">Активных курсов</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-card-icon blue">
      <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    </div>
    <div>
      <div class="stat-card-num"><?= $totalUsers ?></div>
      <div class="stat-card-lbl">Студентов</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-card-icon <?= $newApps > 0 ? 'purple' : 'green' ?>">
      <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/></svg>
    </div>
    <div>
      <div class="stat-card-num"><?= $newApps ?> / <?= $totalApps ?></div>
      <div class="stat-card-lbl">Новых заявок</div>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1.5fr 1fr;gap:2rem;" class="admin-dashboard-grid">

  <!-- Последние заявки -->
  <div>
    <div class="section-bar">
      <h2>Последние заявки на курсы</h2>
      <a href="<?= BASE_URL ?>/admin/applications.php" class="btn btn-ghost btn-sm">Все →</a>
    </div>
    <?php if ($recentApps): ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Студент</th>
              <th>Курс</th>
              <th>Статус</th>
              <th>Дата</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentApps as $app): ?>
              <tr>
                <td><?= e($app['user_name']) ?></td>
                <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= e($app['course_title']) ?></td>
                <td><span class="badge" style="color:<?= e($app['status_color']) ?>;background:<?= e($app['status_color']) ?>1A;"><?= e($app['status_name']) ?></span></td>
                <td class="text-muted text-small"><?= timeAgo($app['created_at']) ?></td>
                <td><a href="<?= BASE_URL ?>/admin/application.php?id=<?= $app['id'] ?>" class="btn btn-ghost btn-sm">Открыть</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="empty-state" style="padding:2rem;"><div class="empty-icon">📋</div><h3>Заявок пока нет</h3></div>
    <?php endif; ?>
  </div>

  <!-- Заявки с сайта -->
  <div>
    <div class="section-bar">
      <h2>Заявки с сайта <?php if ($landingNew > 0): ?><span class="badge badge-purple"><?= $landingNew ?></span><?php endif; ?></h2>
      <a href="<?= BASE_URL ?>/admin/landing_requests.php" class="btn btn-ghost btn-sm">Все →</a>
    </div>
    <?php if ($recentLanding): ?>
      <div class="card" style="padding:0;overflow:hidden;">
        <?php foreach ($recentLanding as $r): ?>
          <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--gray-100);display:flex;align-items:center;justify-content:space-between;gap:1rem;">
            <div>
              <p style="font-size:.9rem;font-weight:600;color:var(--gray-900);"><?= e($r['name']) ?></p>
              <p class="text-muted text-small"><?= e($r['email']) ?> · <?= timeAgo($r['created_at']) ?></p>
            </div>
            <?php
              $typeLabel = $r['request_type'] === 'free_course' ? 'Бесплатный курс' : 'Консультация';
              $badgeClass = $r['status'] === 'new' ? 'badge-purple' : ($r['status'] === 'completed' ? 'badge-green' : 'badge-yellow');
            ?>
            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:.375rem;">
              <span class="badge badge-gray" style="font-size:.75rem;"><?= $typeLabel ?></span>
              <span class="badge <?= $badgeClass ?>"><?= e(requestStatusLabel($r['status'])) ?></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state" style="padding:2rem;"><div class="empty-icon">📩</div><h3>Заявок нет</h3></div>
    <?php endif; ?>
  </div>

</div>

<style>
@media(max-width:900px) {
  .admin-stats { grid-template-columns:1fr!important; }
  .admin-dashboard-grid { grid-template-columns:1fr!important; }
}
</style>

<?php require_once __DIR__ . '/../includes/admin_end.php'; ?>
