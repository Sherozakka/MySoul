<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) redirect('/cabinet/index.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $error = 'Введите email и пароль.';
    } else {
        $db   = getDB();
        $stmt = $db->prepare(
            "SELECT u.*, r.slug AS role_slug FROM users u JOIN roles r ON u.role_id = r.id WHERE u.email = ?"
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            loginUser($user);
            redirect(isAdmin() ? '/admin/index.php' : '/cabinet/index.php');
        } else {
            $error = 'Неверный email или пароль.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Вход — MySoul</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="auth-wrap">

  <div class="auth-aside">
    <div class="auth-aside-logo"><span>My</span>Soul</div>
    <div class="auth-aside-quote">
      <blockquote>«Познать других — значит быть мудрым. Познать себя — значит быть просветлённым.»</blockquote>
      <cite>— Лао-цзы</cite>
      <div class="auth-aside-dots">
        <span class="active"></span><span></span><span></span>
      </div>
    </div>
  </div>

  <div class="auth-content">
    <div class="auth-box animate-fade-in-up">
      <a href="<?= BASE_URL ?>/" style="display:inline-flex;align-items:center;gap:.5rem;color:var(--gray-500);font-size:.875rem;margin-bottom:2rem;text-decoration:none;">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
        На главную
      </a>

      <h1>С возвращением</h1>
      <p class="auth-sub">Войдите в свой аккаунт MySoul</p>

      <?php if ($error): ?>
        <div class="alert alert-error"><span class="alert-icon">✕</span><?= e($error) ?></div>
      <?php endif; ?>

      <form method="POST" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

        <div class="form-group">
          <label>Email</label>
          <input class="form-control" type="email" name="email"
                 value="<?= e($_POST['email'] ?? '') ?>"
                 placeholder="example@mail.ru" autocomplete="email" required autofocus>
        </div>
        <div class="form-group">
          <label>Пароль</label>
          <input class="form-control" type="password" name="password"
                 placeholder="Введите пароль" autocomplete="current-password" required>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;margin-top:.5rem;">
          Войти
        </button>
      </form>

      <p style="text-align:center;margin-top:1.5rem;font-size:.9rem;color:var(--gray-500);">
        Нет аккаунта? <a href="<?= BASE_URL ?>/register.php" class="auth-link">Зарегистрироваться</a>
      </p>
    </div>
  </div>
</div>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
