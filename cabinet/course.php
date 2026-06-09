<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$db   = getDB();
$slug = trim($_GET['slug'] ?? '');
if (!$slug) { header('Location: ' . BASE_URL . '/cabinet/courses.php'); exit; }

$stmt = $db->prepare("SELECT * FROM courses WHERE slug = ? AND status = 'active'");
$stmt->execute([$slug]);
$course = $stmt->fetch();
if (!$course) { header('Location: ' . BASE_URL . '/cabinet/courses.php'); exit; }

$userId = (int)$_SESSION['user_id'];

// Уже подана заявка?
$stmtEx = $db->prepare("SELECT ca.*, s.name AS status_name, s.color AS status_color
    FROM course_applications ca JOIN application_statuses s ON ca.status_id = s.id
    WHERE ca.user_id = ? AND ca.course_id = ?");
$stmtEx->execute([$userId, $course['id']]);
$existing = $stmtEx->fetch();

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$existing) {
    verifyCsrf();
    $comment        = trim($_POST['comment']         ?? '');
    $paymentRequest = !empty($_POST['payment_request']);

    $ins = $db->prepare("INSERT INTO course_applications (user_id, course_id, comment, payment_request) VALUES (?, ?, ?, ?)");
    $ins->execute([$userId, $course['id'], $comment ?: null, (int)$paymentRequest]);
    $appId = $db->lastInsertId();

    // Запись в историю
    $db->prepare("INSERT INTO application_history (application_id, status_id, message, author_id) VALUES (?, 1, ?, ?)")
       ->execute([$appId, 'Заявка подана студентом.', $userId]);

    setFlash('success', 'Заявка успешно подана! Модератор рассмотрит её в ближайшее время.');
    header('Location: ' . BASE_URL . '/cabinet/application.php?id=' . $appId);
    exit;
}

$pageTitle  = e($course['title']);
$activeMenu = 'courses';
require_once __DIR__ . '/../includes/cabinet_layout.php';
$emojis = ['🧘','🌿','💛','🧠','🌟','💜'];
$emoji  = $emojis[$course['id'] % count($emojis)];
$goals   = array_filter(array_map('trim', explode("\n", $course['goals'] ?? '')));
$process = array_filter(array_map('trim', explode("\n", $course['process'] ?? '')));
?>

<?= renderFlash() ?>

<!-- Шапка курса -->
<div class="course-detail-header" data-emoji="<?= $emoji ?>">
  <div class="cd-breadcrumb">
    <a href="<?= BASE_URL ?>/cabinet/courses.php">Курсы</a> /
    <span><?= e($course['title']) ?></span>
  </div>
  <h1><?= e($course['title']) ?></h1>
  <div class="cd-meta">
    <span class="badge badge-purple"><?= e(levelLabel($course['level'])) ?></span>
    <?php if ($course['duration']): ?>
      <span class="badge badge-gray">📅 <?= e($course['duration']) ?></span>
    <?php endif; ?>
    <?php if ($existing): ?>
      <span class="badge" style="color:<?= e($existing['status_color']) ?>;background:<?= e($existing['status_color']) ?>1A;">
        <?= e($existing['status_name']) ?>
      </span>
    <?php endif; ?>
  </div>
</div>

<!-- Тело страницы -->
<div class="cd-body">
  <div class="cd-main">

    <?php if ($course['description']): ?>
    <div class="info-block card">
      <h3>
        <svg width="18" height="18" fill="none" stroke="var(--primary)" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        О курсе
      </h3>
      <div class="content"><?= nl2br(e($course['description'])) ?></div>
    </div>
    <?php endif; ?>

    <?php if ($goals): ?>
    <div class="info-block card">
      <h3>
        <svg width="18" height="18" fill="none" stroke="var(--primary)" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
        Цели обучения
      </h3>
      <ul class="goals-list">
        <?php foreach ($goals as $goal): ?>
          <li><?= e($goal) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

    <?php if ($process): ?>
    <div class="info-block card">
      <h3>
        <svg width="18" height="18" fill="none" stroke="var(--primary)" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        Процесс прохождения
      </h3>
      <ul class="process-list">
        <?php foreach (array_values($process) as $idx => $step): ?>
          <li><div class="process-num"><?= $idx + 1 ?></div> <span><?= e($step) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

  </div>

  <!-- Карточка записи -->
  <aside>
    <div class="apply-card">
      <div class="apply-price <?= (float)$course['price'] <= 0 ? 'free' : '' ?>">
        <?= formatPrice((float)$course['price']) ?>
      </div>
      <div class="apply-duration"><?= $course['duration'] ? 'Длительность: ' . e($course['duration']) : '' ?></div>

      <div class="apply-features">
        <div class="apply-feature">Обратная связь от куратора</div>
        <div class="apply-feature">Доступ к записям занятий</div>
        <div class="apply-feature">Чат поддержки</div>
        <div class="apply-feature">Сертификат по итогам</div>
      </div>

      <?php if ($existing): ?>
        <div class="alert alert-info" data-persist>
          <span class="alert-icon">ℹ</span>
          Вы уже подали заявку на этот курс.
          <a href="<?= BASE_URL ?>/cabinet/application.php?id=<?= $existing['id'] ?>">Посмотреть</a>
        </div>
      <?php else: ?>
        <button onclick="document.getElementById('applyForm').scrollIntoView({behavior:'smooth'})"
                class="btn btn-primary" style="width:100%;margin-bottom:.75rem;">
          Подать заявление
        </button>
        <p class="text-muted text-center" style="font-size:.8125rem;">Модератор рассмотрит заявку и свяжется с вами</p>
      <?php endif; ?>
    </div>
  </aside>
</div>

<!-- Форма заявки -->
<?php if (!$existing): ?>
<div id="applyForm" class="card" style="margin-top:2rem;">
  <h2 style="font-size:1.25rem;font-weight:700;margin-bottom:.5rem;">Подать заявление на курс</h2>
  <p class="text-muted" style="margin-bottom:1.5rem;">Оставьте комментарий для модератора и запросите информацию об оплате.</p>

  <?php if ($errors): ?>
    <div class="alert alert-error"><span class="alert-icon">✕</span><?= implode('<br>', array_map('e', $errors)) ?></div>
  <?php endif; ?>

  <form method="POST">
    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
    <div class="form-group">
      <label>Комментарий для модератора</label>
      <textarea class="form-control" name="comment" rows="4"
                placeholder="Расскажите о себе, своём опыте, задайте вопросы модератору..."><?= e($_POST['comment'] ?? '') ?></textarea>
      <div class="form-hint">Необязательно, но помогает модератору лучше понять ваши потребности.</div>
    </div>
    <div class="form-group">
      <label class="form-check">
        <input type="checkbox" name="payment_request" value="1" <?= !empty($_POST['payment_request']) ? 'checked' : '' ?>>
        <span>Запросить информацию о способах оплаты</span>
      </label>
    </div>
    <button type="submit" class="btn btn-primary">
      Отправить заявление
    </button>
  </form>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/cabinet_end.php'; ?>
