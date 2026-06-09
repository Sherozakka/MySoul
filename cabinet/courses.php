<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle  = 'Каталог курсов';
$activeMenu = 'courses';
require_once __DIR__ . '/../includes/cabinet_layout.php';

$db     = getDB();
$search = trim($_GET['q']     ?? '');
$level  = trim($_GET['level'] ?? '');

$where  = ["c.status = 'active'"];
$params = [];
if ($search) { $where[] = "(c.title LIKE ? OR c.short_description LIKE ?)"; $params[] = "%{$search}%"; $params[] = "%{$search}%"; }
if ($level)  { $where[] = "c.level = ?"; $params[] = $level; }

$sql = "SELECT c.* FROM courses c WHERE " . implode(' AND ', $where) . " ORDER BY c.created_at DESC";
$stmt = $db->prepare($sql); $stmt->execute($params);
$courses = $stmt->fetchAll();

// Проверяем, на какие курсы уже подана заявка
$userId = (int)$_SESSION['user_id'];
$applied = [];
if ($courses) {
    $ids  = implode(',', array_column($courses, 'id'));
    $rows = $db->query("SELECT course_id FROM course_applications WHERE user_id = {$userId} AND course_id IN ({$ids})")->fetchAll();
    $applied = array_column($rows, 'course_id');
}

$emojis  = ['🧘','🌿','💛','🧠','🌟','💜','🎯','🔮','🌸','🦋'];
$levels  = ['beginner' => 'Начальный', 'intermediate' => 'Средний', 'advanced' => 'Продвинутый'];
?>

<div class="page-title">Каталог курсов</div>
<p class="page-sub">Выберите курс и начните своё путешествие к себе</p>

<!-- Фильтры -->
<form method="GET" style="display:flex;gap:1rem;margin-bottom:2rem;flex-wrap:wrap;">
  <input class="form-control" type="search" name="q"
         value="<?= e($search) ?>" placeholder="Поиск курсов..."
         style="max-width:320px;">
  <select class="form-control" name="level" style="max-width:200px;" onchange="this.form.submit()">
    <option value="">Все уровни</option>
    <?php foreach ($levels as $val => $lbl): ?>
      <option value="<?= $val ?>" <?= $level === $val ? 'selected' : '' ?>><?= $lbl ?></option>
    <?php endforeach; ?>
  </select>
  <?php if ($search || $level): ?>
    <a href="<?= BASE_URL ?>/cabinet/courses.php" class="btn btn-ghost btn-sm">Сбросить</a>
  <?php endif; ?>
</form>

<?php if ($courses): ?>
  <div class="courses-grid">
    <?php foreach ($courses as $i => $c): ?>
      <?php $emoji = $emojis[$i % count($emojis)]; ?>
      <div class="course-card">
        <div class="course-card-thumb"><?= $emoji ?></div>
        <div class="course-card-body">
          <div class="course-meta">
            <span class="badge badge-purple"><?= e(levelLabel($c['level'])) ?></span>
            <?php if ($c['duration']): ?>
              <span class="text-muted text-small">📅 <?= e($c['duration']) ?></span>
            <?php endif; ?>
          </div>
          <h3><?= e($c['title']) ?></h3>
          <p class="desc"><?= e($c['short_description']) ?></p>
          <div class="course-card-footer">
            <span class="course-price <?= (float)$c['price'] <= 0 ? 'free' : '' ?>">
              <?= formatPrice((float)$c['price']) ?>
            </span>
            <a href="<?= BASE_URL ?>/cabinet/course.php?slug=<?= e($c['slug']) ?>"
               class="btn btn-primary btn-sm">
              <?= in_array($c['id'], $applied) ? 'Открыть' : 'Подробнее' ?>
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="empty-state">
    <div class="empty-icon">📚</div>
    <h3>Курсов не найдено</h3>
    <p>Попробуйте изменить параметры поиска или вернитесь позже — курсы скоро появятся.</p>
    <?php if ($search || $level): ?>
      <a href="<?= BASE_URL ?>/cabinet/courses.php" class="btn btn-outline btn-sm" style="margin-top:1rem;">Сбросить фильтры</a>
    <?php endif; ?>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/cabinet_end.php'; ?>
