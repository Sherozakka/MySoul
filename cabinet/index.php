<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle  = 'Главная';
$activeMenu = 'dashboard';
require_once __DIR__ . '/../includes/cabinet_layout.php';

$db     = getDB();
$userId = (int)$_SESSION['user_id'];

// Статистика пользователя
$stmtA = $db->prepare("SELECT COUNT(*) FROM course_applications WHERE user_id = ?"); $stmtA->execute([$userId]); $appsTotal = (int)$stmtA->fetchColumn();
$stmtB = $db->prepare("SELECT COUNT(*) FROM course_applications ca JOIN application_statuses s ON ca.status_id = s.id WHERE ca.user_id = ? AND s.slug IN ('in_progress','completed')"); $stmtB->execute([$userId]); $active = (int)$stmtB->fetchColumn();
$stmtC = $db->prepare("SELECT COUNT(*) FROM course_applications ca JOIN application_statuses s ON ca.status_id = s.id WHERE ca.user_id = ? AND s.slug = 'completed'"); $stmtC->execute([$userId]); $completed = (int)$stmtC->fetchColumn();

// Последние заявки
$stmtApps = $db->prepare("
    SELECT ca.*, c.title AS course_title, c.slug AS course_slug,
           s.name AS status_name, s.color AS status_color
    FROM course_applications ca
    JOIN courses c ON ca.course_id = c.id
    JOIN application_statuses s ON ca.status_id = s.id
    WHERE ca.user_id = ?
    ORDER BY ca.updated_at DESC
    LIMIT 3
");
$stmtApps->execute([$userId]);
$recentApps = $stmtApps->fetchAll();

// Активные курсы
$stmtCourses = $db->prepare("
    SELECT * FROM courses WHERE status = 'active' ORDER BY created_at DESC LIMIT 3
");
$stmtCourses->execute();
$courses = $stmtCourses->fetchAll();
$emojis  = ['🧘','🌿','💛','🧠','🌟','💜'];
?>

<?= renderFlash() ?>

<!-- Приветственный баннер -->
<div class="welcome-banner">
  <div>
    <h2>Привет, <?= e(explode(' ', $user['name'])[0]) ?>! 👋</h2>
    <p>Рады видеть вас снова. Продолжайте путь к себе.</p>
  </div>
  <a href="<?= BASE_URL ?>/cabinet/courses.php" class="btn welcome-btn">
    Смотреть курсы →
  </a>
</div>

<!-- Статистика -->
<div class="stats-row">
  <div class="stat-card">
    <div class="stat-card-icon purple">
      <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
    </div>
    <div>
      <div class="stat-card-num"><?= $appsTotal ?></div>
      <div class="stat-card-lbl">Всего заявок</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-card-icon blue">
      <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
    </div>
    <div>
      <div class="stat-card-num"><?= $active ?></div>
      <div class="stat-card-lbl">Активных курсов</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-card-icon green">
      <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
    </div>
    <div>
      <div class="stat-card-num"><?= $completed ?></div>
      <div class="stat-card-lbl">Завершено</div>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:2rem;align-items:start;" class="dashboard-grid">

  <!-- Последние заявки -->
  <div>
    <div class="section-bar">
      <h2>Последние заявки</h2>
      <a href="<?= BASE_URL ?>/cabinet/applications.php" class="btn btn-ghost btn-sm">Все заявки →</a>
    </div>

    <?php if ($recentApps): ?>
      <div class="applications-list">
        <?php foreach ($recentApps as $app): ?>
          <div class="application-item">
            <div class="app-course-icon">📋</div>
            <div class="app-info">
              <div class="app-course-name"><?= e($app['course_title']) ?></div>
              <div class="app-meta"><?= formatDate($app['created_at']) ?></div>
              <span class="badge" style="color:<?= e($app['status_color']) ?>;background:<?= e($app['status_color']) ?>1A;">
                <?= e($app['status_name']) ?>
              </span>
              <?php if ($app['moderator_response']): ?>
                <div class="app-response">
                  <strong>Ответ модератора:</strong>
                  <?= e(mb_substr($app['moderator_response'], 0, 120)) ?><?= mb_strlen($app['moderator_response']) > 120 ? '…' : '' ?>
                </div>
              <?php endif; ?>
            </div>
            <a href="<?= BASE_URL ?>/cabinet/application.php?id=<?= $app['id'] ?>" class="btn btn-ghost btn-sm">
              Подробнее
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state" style="padding:2rem;background:var(--white);border-radius:var(--radius-lg);border:1.5px solid var(--gray-200);">
        <div class="empty-icon">📋</div>
        <h3>Заявок пока нет</h3>
        <p>Выберите интересующий курс и подайте заявление.</p>
        <a href="<?= BASE_URL ?>/cabinet/courses.php" class="btn btn-primary btn-sm" style="margin-top:1rem;">
          Смотреть курсы
        </a>
      </div>
    <?php endif; ?>
  </div>

  <!-- Советы -->
  <div>
    <div class="section-bar"><h2>Совет дня</h2></div>
    <div class="card" style="border-left:4px solid var(--primary);">
      <div style="font-size:1.75rem;margin-bottom:.875rem;">💡</div>
      <p style="font-size:.9375rem;color:var(--gray-700);line-height:1.7;">
        Уделите сегодня 10 минут практике осознанного дыхания. Это простое упражнение снижает уровень кортизола и помогает восстановить контакт с собой.
      </p>
    </div>

    <div class="section-bar" style="margin-top:1.5rem;"><h2>Доступные курсы</h2></div>
    <?php foreach ($courses as $i => $c): ?>
      <a href="<?= BASE_URL ?>/cabinet/course.php?slug=<?= e($c['slug']) ?>"
         style="display:flex;align-items:center;gap:.875rem;padding:.875rem;background:var(--white);border:1.5px solid var(--gray-200);border-radius:var(--radius);margin-bottom:.75rem;text-decoration:none;transition:all .2s;"
         onmouseover="this.style.borderColor='var(--primary-border)'"
         onmouseout="this.style.borderColor='var(--gray-200)'">
        <div style="width:40px;height:40px;background:var(--primary-bg);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0;">
          <?= $emojis[$i % count($emojis)] ?>
        </div>
        <div style="flex:1;min-width:0;">
          <div style="font-size:.875rem;font-weight:600;color:var(--gray-900);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($c['title']) ?></div>
          <div style="font-size:.8125rem;color:var(--gray-500);"><?= formatPrice((float)$c['price']) ?></div>
        </div>
        <svg width="16" height="16" fill="none" stroke="var(--gray-400)" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
      </a>
    <?php endforeach; ?>
    <?php if (!$courses): ?>
      <p class="text-muted">Курсы скоро появятся.</p>
    <?php endif; ?>
  </div>
</div>

<style>
@media(max-width:900px) {
  .dashboard-grid { grid-template-columns: 1fr !important; }
}
</style>

<?php require_once __DIR__ . '/../includes/cabinet_end.php'; ?>
