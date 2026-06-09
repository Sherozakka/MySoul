<?php
/**
 * MySoul — Первичная настройка администратора
 * Запустите один раз, затем УДАЛИТЕ этот файл!
 */
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $phone    = trim($_POST['phone']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm']  ?? '');

    if (!$name || !$email || !$password) {
        $error = 'Заполните все обязательные поля.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некорректный email.';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен содержать минимум 6 символов.';
    } elseif ($password !== $confirm) {
        $error = 'Пароли не совпадают.';
    } else {
        $db = getDB();
        $exists = $db->prepare("SELECT id FROM users WHERE email = ?");
        $exists->execute([$email]);
        if ($exists->fetch()) {
            $error = 'Пользователь с таким email уже существует.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $db->prepare(
                "INSERT INTO users (role_id, name, email, phone, password) VALUES (2, ?, ?, ?, ?)"
            );
            $stmt->execute([$name, $email, $phone ?: null, $hash]);

            // Привязать демо-курсы к этому администратору
            $adminId = $db->lastInsertId();
            $db->prepare("UPDATE courses SET created_by = ? WHERE created_by IS NULL")
               ->execute([$adminId]);

            $success = 'Администратор успешно создан! Войдите через <a href="login.php">страницу входа</a>. <strong>Не забудьте удалить setup.php!</strong>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Установка MySoul</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Inter', sans-serif; background: #F5F3FF; min-height: 100vh;
         display: flex; align-items: center; justify-content: center; padding: 2rem; }
  .card { background: #fff; border-radius: 16px; padding: 2.5rem; width: 100%; max-width: 480px;
          box-shadow: 0 10px 40px rgba(124,58,237,.12); }
  .logo { font-size: 1.75rem; font-weight: 800; color: #7C3AED; margin-bottom: 0.5rem; }
  h1 { font-size: 1.25rem; font-weight: 600; color: #111827; margin-bottom: 0.5rem; }
  p.sub { font-size: 0.875rem; color: #6B7280; margin-bottom: 2rem; }
  .form-group { margin-bottom: 1.25rem; }
  label { display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.4rem; }
  input { width: 100%; padding: 0.65rem 1rem; border: 1.5px solid #E5E7EB; border-radius: 10px;
          font-family: inherit; font-size: 0.9375rem; color: #111827; outline: none; transition: border-color .2s; }
  input:focus { border-color: #7C3AED; }
  .btn { width: 100%; padding: 0.75rem; background: #7C3AED; color: #fff; border: none;
         border-radius: 10px; font-family: inherit; font-size: 1rem; font-weight: 600;
         cursor: pointer; transition: background .2s; margin-top: 0.5rem; }
  .btn:hover { background: #6D28D9; }
  .alert { padding: 0.875rem 1rem; border-radius: 10px; font-size: 0.875rem; margin-bottom: 1.5rem; }
  .alert-error { background: #FEE2E2; color: #B91C1C; }
  .alert-success { background: #D1FAE5; color: #065F46; }
  .warning { background: #FEF3C7; border: 1px solid #FCD34D; border-radius: 10px;
             padding: 0.75rem 1rem; font-size: 0.8125rem; color: #92400E; margin-bottom: 1.5rem; }
</style>
</head>
<body>
<div class="card">
  <div class="logo">MySoul</div>
  <h1>Создание администратора</h1>
  <p class="sub">Заполните данные для первого аккаунта модератора.</p>

  <div class="warning">⚠️ После создания аккаунта удалите этот файл с сервера.</div>

  <?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
  <?php else: ?>
  <form method="POST">
    <div class="form-group">
      <label>Имя *</label>
      <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="Администратор" required>
    </div>
    <div class="form-group">
      <label>Email *</label>
      <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="admin@mysoul.ru" required>
    </div>
    <div class="form-group">
      <label>Телефон</label>
      <input type="tel" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" placeholder="+7 900 000-00-00">
    </div>
    <div class="form-group">
      <label>Пароль * (минимум 6 символов)</label>
      <input type="password" name="password" required>
    </div>
    <div class="form-group">
      <label>Повторите пароль *</label>
      <input type="password" name="confirm" required>
    </div>
    <button class="btn" type="submit">Создать администратора</button>
  </form>
  <?php endif; ?>
</div>
</body>
</html>
