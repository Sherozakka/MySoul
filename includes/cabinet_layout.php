<?php
/**
 * Шаблон кабинета (sidebar + topbar)
 * Переменные до подключения:
 *   $pageTitle   — заголовок страницы
 *   $activeMenu  — ключ активного пункта меню
 */
requireLogin();
$user    = getCurrentUser();
$_base   = BASE_URL;
$_title  = isset($pageTitle) ? e($pageTitle) . ' — ' . SITE_NAME : SITE_NAME;
$_active = $activeMenu ?? '';

// Количество непрочитанных заявок (для модератора — не здесь, только юзер)
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="base-url" content="<?= $_base ?>">
  <title><?= $_title ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="<?= $_base ?>/assets/css/style.css">
</head>
<body>

<!-- Мобильный оверлей -->
<div id="sidebarOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:150;"></div>

<div class="app-wrap">

  <!-- Сайдбар -->
  <aside class="sidebar">
    <div class="sidebar-header">
      <a href="<?= $_base ?>/" class="sidebar-logo"><span>My</span>Soul</a>
    </div>

    <nav class="sidebar-nav">
      <div class="sidebar-section-title">Кабинет</div>
      <a href="<?= $_base ?>/cabinet/index.php"
         class="sidebar-link <?= $_active === 'dashboard' ? 'active' : '' ?>">
        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
        Главная
      </a>
      <a href="<?= $_base ?>/cabinet/courses.php"
         class="sidebar-link <?= $_active === 'courses' ? 'active' : '' ?>">
        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
        Курсы
      </a>
      <a href="<?= $_base ?>/cabinet/applications.php"
         class="sidebar-link <?= $_active === 'applications' ? 'active' : '' ?>">
        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        Мои заявки
      </a>

      <div class="sidebar-section-title">Аккаунт</div>
      <a href="<?= $_base ?>/logout.php"
         class="sidebar-link">
        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
        Выйти
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="sidebar-avatar"><?= mb_strtoupper(mb_substr($user['name'], 0, 1)) ?></div>
        <div>
          <div class="sidebar-user-name"><?= e($user['name']) ?></div>
          <div class="sidebar-user-role">Студент</div>
        </div>
      </div>
    </div>
  </aside>

  <!-- Контент -->
  <div class="app-content">
    <div class="app-topbar">
      <div class="d-flex align-center gap-2">
        <button class="mobile-menu-btn" aria-label="Меню">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <span class="topbar-title"><?= isset($pageTitle) ? e($pageTitle) : 'Кабинет' ?></span>
      </div>
      <div class="topbar-actions">
        <?php if (isAdmin()): ?>
          <a href="<?= $_base ?>/admin/index.php" class="btn btn-outline btn-sm">Панель модератора</a>
        <?php endif; ?>
        <div class="sidebar-avatar" style="cursor:default;"><?= mb_strtoupper(mb_substr($user['name'], 0, 1)) ?></div>
      </div>
    </div>

    <main class="page-body">
