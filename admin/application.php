<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$db    = getDB();
$appId = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("
    SELECT ca.*, u.name AS user_name, u.email AS user_email, u.phone AS user_phone,
           c.title AS course_title, c.slug AS course_slug, c.price,
           s.name AS status_name, s.color AS status_color, s.id AS status_id
    FROM course_applications ca
    JOIN users u ON ca.user_id=u.id
    JOIN courses c ON ca.course_id=c.id
    JOIN application_statuses s ON ca.status_id=s.id
    WHERE ca.id = ?
");
$stmt->execute([$appId]);
$app = $stmt->fetch();
if (!$app) { setFlash('error','Заявка не найдена.'); redirect('/admin/applications.php'); }

$statuses = $db->query("SELECT * FROM application_statuses ORDER BY id")->fetchAll();

// Обработка формы ответа
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $newStatusId  = (int)($_POST['status_id'] ?? $app['status_id']);
    $response     = trim($_POST['moderator_response'] ?? '');
    $nextSteps    = trim($_POST['next_steps']         ?? '');
    $message      = trim($_POST['history_message']    ?? '');

    $db->prepare("UPDATE course_applications SET status_id=?, moderator_response=?, next_steps=?, updated_at=NOW() WHERE id=?")
       ->execute([$newStatusId, $response ?: null, $nextSteps ?: null, $appId]);

    // Запись в историю
    $db->prepare("INSERT INTO application_history (application_id, status_id, message, author_id) VALUES (?,?,?,?)")
       ->execute([$appId, $newStatusId, $message ?: null, (int)$_SESSION['user_id']]);

    setFlash('success', 'Заявка обновлена.');
    header('Location: ' . BASE_URL . '/admin/application.php?id=' . $appId); exit;
}

// История
$histItems = $db->prepare("
    SELECT h.*, s.name AS status_name, s.color AS status_color, u.name AS author_name
    FROM application_history h
    LEFT JOIN application_statuses s ON h.status_id=s.id
    LEFT JOIN users u ON h.author_id=u.id
    WHERE h.application_id=?
    ORDER BY h.created_at ASC
");
$histItems->execute([$appId]);
$history = $histItems->fetchAll();

$pageTitle  = 'Заявка #' . $appId;
$activeMenu = 'applications';
require_once __DIR__ . '/../includes/admin_layout.php';
?>

<?= renderFlash() ?>

<div class="cd-breadcrumb" style="margin-bottom:1.5rem;">
  <a href="<?= BASE_URL ?>/admin/applications.php">Заявки</a> /
  <span>Заявка #<?= $appId ?></span>
</div>

<div style="display:grid;grid-template-columns:1fr 320px;gap:2rem;align-items:start;" class="app-admin-grid">

  <!-- Основная информация -->
  <div>
    <!-- Карточка студента -->
    <div class="card" style="margin-bottom:1.5rem;">
      <h3 style="font-size:1rem;font-weight:700;margin-bottom:1.25rem;">Информация о студенте</h3>
      <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.25rem;">
        <div class="sidebar-avatar" style="width:52px;height:52px;font-size:1.25rem;">
          <?= mb_strtoupper(mb_substr($app['user_name'],0,1)) ?>
        </div>
        <div>
          <p style="font-size:1.0625rem;font-weight:700;color:var(--gray-900);"><?= e($app['user_name']) ?></p>
          <p class="text-muted text-small"><?= e($app['user_email']) ?></p>
          <?php if ($app['user_phone']): ?><p class="text-muted text-small"><?= e($app['user_phone']) ?></p><?php endif; ?>
        </div>
      </div>
      <div style="padding-top:1.25rem;border-top:1px solid var(--gray-100);">
        <p style="font-weight:600;font-size:.9375rem;color:var(--gray-900);"><?= e($app['course_title']) ?></p>
        <p class="text-muted text-small">Курс · <?= formatPrice((float)$app['price']) ?></p>
      </div>
      <?php if ($app['comment']): ?>
        <div style="margin-top:1.25rem;padding:1rem;background:var(--gray-50);border-radius:var(--radius-sm);">
          <p style="font-size:.8125rem;font-weight:600;color:var(--gray-500);margin-bottom:.5rem;">КОММЕНТАРИЙ СТУДЕНТА</p>
          <p style="font-size:.9375rem;color:var(--gray-700);line-height:1.7;"><?= nl2br(e($app['comment'])) ?></p>
        </div>
      <?php endif; ?>
      <?php if ($app['payment_request']): ?>
        <div class="alert alert-warning" style="margin-top:1rem;margin-bottom:0;" data-persist>
          <span class="alert-icon">⚠</span> Студент запросил информацию об оплате.
        </div>
      <?php endif; ?>
    </div>

    <!-- Форма ответа -->
    <div class="card">
      <h3 style="font-size:1rem;font-weight:700;margin-bottom:1.25rem;">Ответ и управление заявкой</h3>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

        <div class="form-group">
          <label>Изменить статус</label>
          <select class="form-control" name="status_id">
            <?php foreach ($statuses as $st): ?>
              <option value="<?= $st['id'] ?>" <?= $st['id']==$app['status_id']?'selected':'' ?>>
                <?= e($st['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label>Ответ студенту</label>
          <textarea class="form-control" name="moderator_response" rows="4"
                    placeholder="Ваш ответ на заявление студента..."><?= e($app['moderator_response'] ?? '') ?></textarea>
          <div class="form-hint">Студент увидит этот ответ в своём личном кабинете.</div>
        </div>

        <div class="form-group">
          <label>Следующий шаг / Инструкции</label>
          <textarea class="form-control" name="next_steps" rows="3"
                    placeholder="Что нужно сделать студенту дальше: ссылка на оплату, расписание, доступ к курсу..."><?= e($app['next_steps'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
          <label>Заметка в историю (необязательно)</label>
          <input class="form-control" type="text" name="history_message"
                 placeholder="Комментарий для истории изменений...">
        </div>

        <button type="submit" class="btn btn-primary">Сохранить и отправить ответ</button>
      </form>
    </div>
  </div>

  <!-- Боковая панель: история -->
  <div>
    <div class="card">
      <h3 style="font-size:.9375rem;font-weight:700;margin-bottom:1rem;">Статус заявки</h3>
      <span class="badge" style="font-size:.875rem;padding:.5rem 1rem;color:<?= e($app['status_color']) ?>;background:<?= e($app['status_color']) ?>1A;">
        <?= e($app['status_name']) ?>
      </span>
      <div style="margin-top:1.25rem;display:flex;flex-direction:column;gap:.75rem;">
        <div>
          <p class="text-small text-muted">Дата подачи</p>
          <p style="font-size:.9375rem;"><?= formatDate($app['created_at'], true) ?></p>
        </div>
        <div>
          <p class="text-small text-muted">Обновлено</p>
          <p style="font-size:.9375rem;"><?= timeAgo($app['updated_at']) ?></p>
        </div>
      </div>
      <div style="margin-top:1.25rem;padding-top:1.25rem;border-top:1px solid var(--gray-100);">
        <a href="<?= BASE_URL ?>/admin/applications.php" class="btn btn-ghost" style="width:100%;">← Все заявки</a>
      </div>
    </div>

    <?php if ($history): ?>
    <div class="card" style="margin-top:1rem;">
      <h3 style="font-size:.9375rem;font-weight:700;margin-bottom:1.25rem;">История</h3>
      <div class="timeline">
        <?php foreach ($history as $h): ?>
          <div class="timeline-item">
            <div class="timeline-meta">
              <?= e($h['author_name'] ?? 'Система') ?> · <?= timeAgo($h['created_at']) ?>
              <?php if ($h['status_name']): ?>
                → <span style="font-weight:600;color:<?= e($h['status_color']??'#666') ?>"><?= e($h['status_name']) ?></span>
              <?php endif; ?>
            </div>
            <?php if ($h['message']): ?>
              <div class="timeline-body">
                <p style="font-size:.875rem;"><?= nl2br(e($h['message'])) ?></p>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>

</div>

<style>
@media(max-width:900px) { .app-admin-grid { grid-template-columns:1fr!important; } }
</style>

<?php require_once __DIR__ . '/../includes/admin_end.php'; ?>
