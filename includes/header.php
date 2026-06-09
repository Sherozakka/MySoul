<?php
/**
 * Публичный HTML-хедер + навигация
 * Переменные до подключения:
 *   $pageTitle   — заголовок вкладки (необязательно)
 *   $bodyClass   — CSS-класс body (необязательно)
 */
if (!defined('BASE_URL')) require_once __DIR__ . '/config.php';
$_pageTitle = isset($pageTitle) ? e($pageTitle) . ' — ' . SITE_NAME : SITE_NAME;
$_base      = BASE_URL;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="base-url" content="<?= $_base ?>">
  <title><?= $_pageTitle ?></title>
  <meta name="description" content="MySoul — современная платформа онлайн-обучения по психологии. Практические курсы для личностного роста.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="<?= $_base ?>/assets/css/style.css">
</head>
<body class="<?= isset($bodyClass) ? e($bodyClass) : '' ?>">

<header class="public-nav">
  <div class="container">
    <a href="<?= $_base ?>/" class="nav-logo"><span>My</span>Soul</a>
    <nav class="nav-links">
      <?php if (isLoggedIn()): ?>
        <a href="<?= $_base ?>/cabinet/index.php" class="btn btn-ghost">Кабинет</a>
        <?php if (isAdmin()): ?>
          <a href="<?= $_base ?>/admin/index.php" class="btn btn-outline btn-sm">Панель</a>
        <?php endif; ?>
      <?php else: ?>
        <a href="<?= $_base ?>/login.php" class="btn btn-ghost">Войти</a>
        <a href="<?= $_base ?>/register.php" class="btn btn-primary btn-sm">Регистрация</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
