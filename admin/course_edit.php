<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$db     = getDB();
$editId = (int)($_GET['id'] ?? 0);
$course = null;

if ($editId) {
    $s = $db->prepare("SELECT * FROM courses WHERE id = ?"); $s->execute([$editId]);
    $course = $s->fetch();
    if (!$course) { setFlash('error', 'Курс не найден.'); redirect('/admin/courses.php'); }
}

$errors = [];
$vals   = $course ?: ['title'=>'','slug'=>'','short_description'=>'','description'=>'','goals'=>'','process'=>'','price'=>'0','duration'=>'','level'=>'beginner','status'=>'draft'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $vals['title']             = trim($_POST['title']             ?? '');
    $vals['short_description'] = trim($_POST['short_description'] ?? '');
    $vals['description']       = trim($_POST['description']       ?? '');
    $vals['goals']             = trim($_POST['goals']             ?? '');
    $vals['process']           = trim($_POST['process']           ?? '');
    $vals['price']             = trim($_POST['price']             ?? '0');
    $vals['duration']          = trim($_POST['duration']          ?? '');
    $vals['level']             = in_array($_POST['level'] ?? '', ['beginner','intermediate','advanced']) ? $_POST['level'] : 'beginner';
    $vals['status']            = in_array($_POST['status'] ?? '', ['active','closed','draft']) ? $_POST['status'] : 'draft';

    if (!$vals['title']) $errors['title'] = 'Введите название курса.';
    if (!is_numeric($vals['price']) || (float)$vals['price'] < 0) $errors['price'] = 'Введите корректную цену.';

    if (!$errors) {
        $slug = uniqueSlug($db, $vals['title'], $editId);
        if ($editId) {
            $db->prepare("UPDATE courses SET title=?,slug=?,short_description=?,description=?,goals=?,process=?,price=?,duration=?,level=?,status=?,updated_at=NOW() WHERE id=?")
               ->execute([$vals['title'],$slug,$vals['short_description'],$vals['description'],$vals['goals'],$vals['process'],(float)$vals['price'],$vals['duration'],$vals['level'],$vals['status'],$editId]);
            setFlash('success', 'Курс обновлён.');
        } else {
            $db->prepare("INSERT INTO courses (title,slug,short_description,description,goals,process,price,duration,level,status,created_by) VALUES (?,?,?,?,?,?,?,?,?,?,?)")
               ->execute([$vals['title'],$slug,$vals['short_description'],$vals['description'],$vals['goals'],$vals['process'],(float)$vals['price'],$vals['duration'],$vals['level'],$vals['status'],(int)$_SESSION['user_id']]);
            setFlash('success', 'Курс создан!');
        }
        redirect('/admin/courses.php');
    }
}

$pageTitle  = $editId ? 'Редактировать курс' : 'Новый курс';
$activeMenu = 'courses';
require_once __DIR__ . '/../includes/admin_layout.php';
?>

<?= renderFlash() ?>

<div class="cd-breadcrumb" style="margin-bottom:1.5rem;">
  <a href="<?= BASE_URL ?>/admin/courses.php">Курсы</a> /
  <span><?= $editId ? 'Редактировать' : 'Новый курс' ?></span>
</div>

<div style="display:grid;grid-template-columns:1fr 280px;gap:2rem;align-items:start;" class="course-form-grid">

  <form method="POST" id="courseForm">
    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

    <!-- Основная информация -->
    <div class="card" style="margin-bottom:1.5rem;">
      <h3 style="font-size:1rem;font-weight:700;margin-bottom:1.25rem;">Основная информация</h3>

      <div class="form-group">
        <label>Название курса <span class="form-required">*</span></label>
        <input class="form-control <?= isset($errors['title'])?'is-invalid':'' ?>"
               type="text" name="title" value="<?= e($vals['title']) ?>"
               placeholder="Например: Путь к себе" required autofocus>
        <?php if (isset($errors['title'])): ?><div class="form-error"><?= e($errors['title']) ?></div><?php endif; ?>
      </div>

      <div class="form-group">
        <label>Краткое описание</label>
        <textarea class="form-control" name="short_description" rows="2"
                  placeholder="Одно-два предложения для превью курса"><?= e($vals['short_description']) ?></textarea>
      </div>

      <div class="form-group">
        <label>Полное описание</label>
        <textarea class="form-control" name="description" rows="8"
                  placeholder="Расскажите подробно о курсе: для кого он, что изучается, какой подход используется..."><?= e($vals['description']) ?></textarea>
      </div>
    </div>

    <!-- Цели и процесс -->
    <div class="card" style="margin-bottom:1.5rem;">
      <h3 style="font-size:1rem;font-weight:700;margin-bottom:1.25rem;">Цели и процесс</h3>

      <div class="form-group">
        <label>Цели обучения</label>
        <textarea class="form-control" name="goals" rows="5"
                  placeholder="Каждая цель — с новой строки:&#10;Понять свои сильные стороны&#10;Освоить техники саморегуляции&#10;..."><?= e($vals['goals']) ?></textarea>
        <div class="form-hint">Каждый пункт — с новой строки. Будут отображены как список ✓</div>
      </div>

      <div class="form-group">
        <label>Процесс прохождения</label>
        <textarea class="form-control" name="process" rows="5"
                  placeholder="Каждый шаг — с новой строки:&#10;8 онлайн-занятий по 90 минут&#10;Практические упражнения&#10;..."><?= e($vals['process']) ?></textarea>
        <div class="form-hint">Каждый шаг — с новой строки. Будут отображены как нумерованный список.</div>
      </div>
    </div>
  </form>

  <!-- Боковая панель настроек -->
  <div>
    <div class="card" style="margin-bottom:1rem;">
      <h3 style="font-size:.9375rem;font-weight:700;margin-bottom:1.25rem;">Параметры</h3>

      <div class="form-group">
        <label>Статус</label>
        <select class="form-control" name="status" form="courseForm">
          <option value="draft"  <?= $vals['status']==='draft'  ?'selected':'' ?>>Черновик</option>
          <option value="active" <?= $vals['status']==='active' ?'selected':'' ?>>Активен (виден студентам)</option>
          <option value="closed" <?= $vals['status']==='closed' ?'selected':'' ?>>Закрыт (запись закрыта)</option>
        </select>
      </div>

      <div class="form-group">
        <label>Уровень</label>
        <select class="form-control" name="level" form="courseForm">
          <option value="beginner"     <?= $vals['level']==='beginner'     ?'selected':'' ?>>Начальный</option>
          <option value="intermediate" <?= $vals['level']==='intermediate' ?'selected':'' ?>>Средний</option>
          <option value="advanced"     <?= $vals['level']==='advanced'     ?'selected':'' ?>>Продвинутый</option>
        </select>
      </div>

      <div class="form-group">
        <label>Цена (₽) <span class="form-required">*</span></label>
        <input class="form-control <?= isset($errors['price'])?'is-invalid':'' ?>"
               type="number" name="price" min="0" step="100" form="courseForm"
               value="<?= e($vals['price']) ?>" placeholder="0">
        <div class="form-hint">0 — бесплатно</div>
        <?php if (isset($errors['price'])): ?><div class="form-error"><?= e($errors['price']) ?></div><?php endif; ?>
      </div>

      <div class="form-group">
        <label>Длительность</label>
        <input class="form-control" type="text" name="duration" form="courseForm"
               value="<?= e($vals['duration']) ?>" placeholder="Например: 4 недели">
      </div>

      <button type="submit" form="courseForm" class="btn btn-primary" style="width:100%;margin-top:.5rem;">
        <?= $editId ? 'Сохранить изменения' : 'Создать курс' ?>
      </button>
      <a href="<?= BASE_URL ?>/admin/courses.php" class="btn btn-ghost" style="width:100%;margin-top:.5rem;">
        Отмена
      </a>
    </div>

    <?php if ($editId): ?>
    <div class="card">
      <h3 style="font-size:.875rem;font-weight:700;margin-bottom:.875rem;color:var(--gray-500);">Информация</h3>
      <p class="text-small text-muted">Создан: <?= formatDate($course['created_at'], true) ?></p>
      <p class="text-small text-muted" style="margin-top:.375rem;">Обновлён: <?= formatDate($course['updated_at'], true) ?></p>
    </div>
    <?php endif; ?>
  </div>

</div>

<style>
@media(max-width:900px) { .course-form-grid { grid-template-columns:1fr!important; } }
</style>

<?php require_once __DIR__ . '/../includes/admin_end.php'; ?>
