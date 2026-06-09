<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle  = 'Мои заявки';
$activeMenu = 'applications';
require_once __DIR__ . '/../includes/cabinet_layout.php';

$db     = getDB();
$userId = (int)$_SESSION['user_id'];
$filter = trim($_GET['status'] ?? '');

$where  = ["ca.user_id = ?"];
$params = [$userId];
if ($filter) { $where[] = "s.slug = ?"; $params[] = $filter; }

$stmt = $db->prepare("
    SELECT ca.*, c.title AS course_title, c.slug AS course_slug, c.price,
           s.name AS status_name, s.color AS status_color, s.slug AS status_slug
    FROM course_applications ca
    JOIN courses c ON ca.course_id = c.id
    JOIN application_statuses s ON ca.status_id = s.id
    WHERE " . implode(' AND ', $where) . "
    ORDER BY ca.updated_at DESC
");
$stmt->execute($params);
$apps = $stmt->fetchAll();

$statuses = $db->query("SELECT * FROM application_statuses ORDER BY id")->fetchAll();
$emojis   = ['🧘','🌿','💛','🧠','🌟','💜'];
?>

<?= renderFlash() ?>

<div class="page-title">Мои заявки</div>
<p class="page-sub">История ваших заявлений на курсы и ответы модераторов</p>

<!-- Фильтр по статусу -->
<div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:2rem;">
  <a href="<?= BASE_URL ?>/cabinet/applications.php"
     class="badge <?= !$filter ? 'badge-purple' : 'badge-gray' ?>" style="padding:.4rem .9rem;font-size:.8125rem;cursor:pointer;text-decoration:none;">
    Все
  </a>
  <?php foreach ($statuses as $st): ?>
    <a href="?status=<?= e($st['slug']) ?>"
       class="badge" style="padding:.4rem .9rem;font-size:.8125rem;cursor:pointer;text-decoration:none;
              color:<?= $filter === $st['slug'] ? '#fff' : e($st['color']) ?>;
              background:<?= $filter === $st['slug'] ? e($st['color']) : e($st['color']) . '1A' ?>;">
      <?= e($st['name']) ?>
    </a>
  <?php endforeach; ?>
</div>

<?php if ($apps): ?>
  <div class="applications-list">
    <?php foreach ($apps as $i => $app): ?>
      <div class="application-item">
        <div class="app-course-icon"><?= $emojis[$i % count($emojis)] ?></div>
        <div class="app-info">
          <div class="app-course-name"><?= e($app['course_title']) ?></div>
          <div class="app-meta">
            Подано: <?= formatDate($app['created_at'], true) ?>
            · <?= formatPrice((float)$app['price']) ?>
          </div>
          <span class="badge mt-1" style="color:<?= e($app['status_color']) ?>;background:<?= e($app['status_color']) ?>1A;">
            <?= e($app['status_name']) ?>
          </span>
          <?php if ($app['moderator_response']): ?>
            <div class="app-response">
              <strong>Ответ модератора:</strong>
              <?= e(mb_substr($app['moderator_response'], 0, 180)) ?><?= mb_strlen($app['moderator_response']) > 180 ? '…' : '' ?>
            </div>
          <?php endif; ?>
          <?php if ($app['next_steps']): ?>
            <div class="app-response" style="border-left-color:var(--success);margin-top:.5rem;">
              <strong>Следующий шаг:</strong>
              <?= e($app['next_steps']) ?>
            </div>
          <?php endif; ?>
        </div>
        <div style="display:flex;flex-direction:column;gap:.5rem;flex-shrink:0;">
          <a href="<?= BASE_URL ?>/cabinet/application.php?id=<?= $app['id'] ?>"
             class="btn btn-outline btn-sm">Подробнее</a>
          <a href="<?= BASE_URL ?>/cabinet/course.php?slug=<?= e($app['course_slug']) ?>"
             class="btn btn-ghost btn-sm">Курс</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="empty-state">
    <div class="empty-icon">📋</div>
    <h3>Заявок не найдено</h3>
    <?php if ($filter): ?>
      <p>Нет заявок с выбранным статусом.</p>
      <a href="<?= BASE_URL ?>/cabinet/applications.php" class="btn btn-outline btn-sm" style="margin-top:1rem;">Показать все</a>
    <?php else: ?>
      <p>Вы ещё не подавали заявлений на курсы. Найдите подходящий курс и начните обучение!</p>
      <a href="<?= BASE_URL ?>/cabinet/courses.php" class="btn btn-primary btn-sm" style="margin-top:1rem;">Смотреть курсы</a>
    <?php endif; ?>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/cabinet_end.php'; ?>
