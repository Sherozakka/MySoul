<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) redirect('/cabinet/index.php');

$errors = [];
$vals   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $vals['name']     = trim($_POST['name']     ?? '');
    $vals['email']    = trim($_POST['email']    ?? '');
    $vals['phone']    = trim($_POST['phone']    ?? '');
    $vals['password'] = trim($_POST['password'] ?? '');
    $confirm          = trim($_POST['confirm']   ?? '');

    if (!$vals['name'])                        $errors['name']     = 'Введите имя.';
    if (!$vals['email'])                       $errors['email']    = 'Введите email.';
    elseif (!filter_var($vals['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Некорректный email.';
    if (!$vals['password'])                    $errors['password'] = 'Введите пароль.';
    elseif (strlen($vals['password']) < 6)     $errors['password'] = 'Пароль — минимум 6 символов.';
    elseif ($vals['password'] !== $confirm)    $errors['confirm']  = 'Пароли не совпадают.';

    if (!$errors) {
        $db = getDB();
        $exists = $db->prepare("SELECT id FROM users WHERE email = ?");
        $exists->execute([$vals['email']]);
        if ($exists->fetch()) {
            $errors['email'] = 'Пользователь с таким email уже зарегистрирован.';
        } else {
            $hash = password_hash($vals['password'], PASSWORD_BCRYPT);
            $stmt = $db->prepare(
                "INSERT INTO users (role_id, name, email, phone, password) VALUES (1, ?, ?, ?, ?)"
            );
            $stmt->execute([$vals['name'], $vals['email'], $vals['phone'] ?: null, $hash]);

            $stmt2 = $db->prepare(
                "SELECT u.*, r.slug AS role_slug FROM users u JOIN roles r ON u.role_id = r.id WHERE u.id = ?"
            );
            $stmt2->execute([$db->lastInsertId()]);
            loginUser($stmt2->fetch());
            redirect('/cabinet/index.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Регистрация — MySoul</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="auth-wrap">

  <div class="auth-aside">
    <div class="auth-aside-logo"><span>My</span>Soul</div>
    <div class="auth-aside-quote">
      <blockquote>«Первый шаг к изменению — осознание. Второй шаг — принятие.»</blockquote>
      <cite>— Натаниэль Бранден</cite>
      <div class="auth-aside-dots">
        <span></span><span class="active"></span><span></span>
      </div>
    </div>
  </div>

  <div class="auth-content">
    <div class="auth-box animate-fade-in-up">
      <a href="<?= BASE_URL ?>/" style="display:inline-flex;align-items:center;gap:.5rem;color:var(--gray-500);font-size:.875rem;margin-bottom:2rem;text-decoration:none;">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
        На главную
      </a>

      <h1>Создать аккаунт</h1>
      <p class="auth-sub">Присоединяйтесь к MySoul — это бесплатно</p>

      <form method="POST" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

        <div class="form-group">
          <label>Ваше имя <span class="form-required">*</span></label>
          <input class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                 type="text" name="name"
                 value="<?= e($vals['name'] ?? '') ?>"
                 placeholder="Как вас зовут?" autocomplete="name" required autofocus>
          <?php if (isset($errors['name'])): ?><div class="form-error"><?= e($errors['name']) ?></div><?php endif; ?>
        </div>

        <div class="form-group">
          <label>Email <span class="form-required">*</span></label>
          <input class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                 type="email" name="email"
                 value="<?= e($vals['email'] ?? '') ?>"
                 placeholder="example@mail.ru" autocomplete="email" required>
          <?php if (isset($errors['email'])): ?><div class="form-error"><?= e($errors['email']) ?></div><?php endif; ?>
        </div>

        <div class="form-group">
          <label>Телефон</label>
          <input class="form-control" type="tel" name="phone"
                 value="<?= e($vals['phone'] ?? '') ?>"
                 placeholder="+7 900 000-00-00" autocomplete="tel">
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Пароль <span class="form-required">*</span></label>
            <input class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                   type="password" name="password"
                   placeholder="Минимум 6 символов" autocomplete="new-password" required>
            <?php if (isset($errors['password'])): ?><div class="form-error"><?= e($errors['password']) ?></div><?php endif; ?>
          </div>
          <div class="form-group">
            <label>Повторите <span class="form-required">*</span></label>
            <input class="form-control <?= isset($errors['confirm']) ? 'is-invalid' : '' ?>"
                   type="password" name="confirm"
                   placeholder="Ещё раз" autocomplete="new-password" required>
            <?php if (isset($errors['confirm'])): ?><div class="form-error"><?= e($errors['confirm']) ?></div><?php endif; ?>
          </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;margin-top:.5rem;">
          Зарегистрироваться
        </button>
      </form>

      <p style="text-align:center;margin-top:1.5rem;font-size:.9rem;color:var(--gray-500);">
        Уже есть аккаунт? <a href="<?= BASE_URL ?>/login.php" class="auth-link">Войти</a>
      </p>
    </div>
  </div>
</div>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
