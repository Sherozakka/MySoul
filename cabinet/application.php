<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$db     = getDB();
$userId = (int)$_SESSION['user_id'];
$appId  = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("
    SELECT ca.*, c.title AS course_title, c.slug AS course_slug, c.price,
           s.name AS status_name, s.color AS status_color
    FROM course_applications ca
    JOIN courses c ON ca.course_id = c.id
    JOIN application_statuses s ON ca.status_id = s.id
    WHERE ca.id = ? AND ca.user_id = ?
");
$stmt->execute([$appId, $userId]);
$app = $stmt->fetch();
if (!$app) { header('Location: ' . BASE_URL . '/cabinet/applications.php'); exit; }

// История заявки
$history = $db->prepare("
    SELECT h.*, s.name AS status_name, s.color AS status_color,
           u.name AS author_name, u.role_id
    FROM application_history h
    LEFT JOIN application_statuses s ON h.status_id = s.id
    LEFT JOIN users u ON h.author_id = u.id
    WHERE h.application_id = ?
    ORDER BY h.created_at ASC
");
$history->execute([$appId]);
$historyItems = $history->fetchAll();

$pageTitle  = 'Заявка #' . $appId;
$activeMenu = 'applications';
require_once __DIR__ . '/../includes/cabinet_layout.php';
?>

<?= renderFlash() ?>

<div class="cd-breadcrumb" style="margin-bottom:1.5rem;">
  <a href="<?= BASE_URL ?>/cabinet/applications.php">Мои заявки</a> /
  <span>Заявка #<?= $appId ?></span>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:2rem;align-items:start;" class="app-detail-grid">

  <!-- Основная информация -->
  <div>
    <div class="card" style="margin-bottom:1.5rem;">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
        <div>
          <h2 style="font-size:1.25rem;font-weight:800;color:var(--gray-900);margin-bottom:.375rem;">
            <?= e($app['course_title']) ?>
          </h2>
          <p class="text-muted">Заявка от <?= formatDate($app['created_at'], true) ?></p>
        </div>
        <span class="badge" style="font-size:.875rem;padding:.4rem 1rem;color:<?= e($app['status_color']) ?>;background:<?= e($app['status_color']) ?>1A;">
          <?= e($app['status_name']) ?>
        </span>
      </div>

      <?php if ($app['comment']): ?>
        <div style="margin-top:1.25rem;padding-top:1.25rem;border-top:1px solid var(--gray-100);">
          <p style="font-size:.8125rem;font-weight:600;color:var(--gray-500);text-transform:uppercase;letter-spacing:.05em;margin-bottom:.5rem;">Ваш комментарий</p>
          <p style="font-size:.9375rem;color:var(--gray-700);line-height:1.7;"><?= nl2br(e($app['comment'])) ?></p>
        </div>
      <?php endif; ?>

      <?php if ($app['payment_request']): ?>
        <div style="margin-top:1rem;" class="alert alert-info" data-persist>
          <span class="alert-icon">ℹ</span> Вы запросили информацию о способах оплаты.
        </div>
      <?php endif; ?>
    </div>

    <!-- Ответ модератора -->
    <?php if ($app['moderator_response'] || $app['next_steps']): ?>
      <div class="card" style="margin-bottom:1.5rem;border-left:4px solid var(--primary);">
        <h3 style="font-size:1rem;font-weight:700;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem;">
          <svg width="18" height="18" fill="none" stroke="var(--primary)" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
          Ответ модератора
        </h3>
        <?php if ($app['moderator_response']): ?>
          <p style="font-size:.9375rem;color:var(--gray-700);line-height:1.7;margin-bottom:1rem;">
            <?= nl2br(e($app['moderator_response'])) ?>
          </p>
        <?php endif; ?>
        <?php if ($app['next_steps']): ?>
          <div style="background:var(--primary-subtle);border-radius:var(--radius-sm);padding:1rem;">
            <p style="font-size:.8125rem;font-weight:600;color:var(--primary);margin-bottom:.375rem;">Следующий шаг:</p>
            <p style="font-size:.9375rem;color:var(--gray-700);"><?= nl2br(e($app['next_steps'])) ?></p>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <!-- История -->
    <?php if ($historyItems): ?>
      <div class="card">
        <h3 style="font-size:1rem;font-weight:700;margin-bottom:1.5rem;">История изменений</h3>
        <div class="timeline">
          <?php foreach ($historyItems as $h): ?>
            <div class="timeline-item">
              <div class="timeline-meta">
                <?= e($h['author_name'] ?? 'Система') ?> · <?= timeAgo($h['created_at']) ?>
                <?php if ($h['status_name']): ?>
                  — статус изменён на
                  <span style="font-weight:600;color:<?= e($h['status_color'] ?? '#666') ?>">
                    <?= e($h['status_name']) ?>
                  </span>
                <?php endif; ?>
              </div>
              <?php if ($h['message']): ?>
                <div class="timeline-body">
                  <p><?= nl2br(e($h['message'])) ?></p>
                </div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Боковая панель -->
  <div>
    <div class="card">
      <h3 style="font-size:.9375rem;font-weight:700;margin-bottom:1rem;">Детали</h3>
      <div style="display:flex;flex-direction:column;gap:.75rem;">
        <div>
          <p class="text-small" style="color:var(--gray-500);margin-bottom:.2rem;">Стоимость курса</p>
          <p style="font-weight:700;color:var(--gray-900);font-size:1.0625rem;"><?= formatPrice((float)$app['price']) ?></p>
        </div>
        <div>
          <p class="text-small" style="color:var(--gray-500);margin-bottom:.2rem;">Статус заявки</p>
          <span class="badge" style="color:<?= e($app['status_color']) ?>;background:<?= e($app['status_color']) ?>1A;">
            <?= e($app['status_name']) ?>
          </span>
        </div>
        <div>
          <p class="text-small" style="color:var(--gray-500);margin-bottom:.2rem;">Дата подачи</p>
          <p style="font-size:.9375rem;"><?= formatDate($app['created_at'], true) ?></p>
        </div>
        <div>
          <p class="text-small" style="color:var(--gray-500);margin-bottom:.2rem;">Последнее обновление</p>
          <p style="font-size:.9375rem;"><?= timeAgo($app['updated_at']) ?></p>
        </div>
      </div>
      <div style="margin-top:1.5rem;padding-top:1.5rem;border-top:1px solid var(--gray-100);">
        <a href="<?= BASE_URL ?>/cabinet/course.php?slug=<?= e($app['course_slug']) ?>"
           class="btn btn-outline" style="width:100%;margin-bottom:.625rem;">О курсе</a>
        <a href="<?= BASE_URL ?>/cabinet/applications.php"
           class="btn btn-ghost" style="width:100%;">← Все заявки</a>
      </div>
    </div>
  </div>

</div>

<style>
@media(max-width:800px) { .app-detail-grid { grid-template-columns:1fr !important; } }
</style>

<?php require_once __DIR__ . '/../includes/cabinet_end.php'; ?>
