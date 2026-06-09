<?php
/**
 * Шаблон панели модератора
 * Переменные до подключения:
 *   $pageTitle   — заголовок
 *   $activeMenu  — активный пункт меню
 */
requireAdmin();
$user    = getCurrentUser();
$_base   = BASE_URL;
$_title  = isset($pageTitle) ? e($pageTitle) . ' — Панель — ' . SITE_NAME : SITE_NAME;
$_active = $activeMenu ?? '';

// Кол-во новых заявок с сайта
$db = getDB();
$newReqs = (int)$db->query("SELECT COUNT(*) FROM landing_requests WHERE status = 'new'")->fetchColumn();
$newApps = (int)$db->query("SELECT COUNT(*) FROM course_applications WHERE status_id = 1")->fetchColumn();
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
  <style>
    .sidebar { background: #1e1b4b; border-right-color: #312e81; }
    .sidebar-header { border-bottom-color: #312e81; }
    .sidebar-logo { color: #fff; }
    .sidebar-logo span { color: #a78bfa; }
    .sidebar-section-title { color: #6366f1; }
    .sidebar-link { color: #a5b4fc; }
    .sidebar-link:hover { background: rgba(167,139,250,.12); color: #e0e7ff; }
    .sidebar-link.active { background: rgba(167,139,250,.2); color: #fff; }
    .sidebar-user-name { color: #e0e7ff; }
    .sidebar-user-role { color: #6366f1; }
    .sidebar-footer { border-top-color: #312e81; }
    .sidebar-avatar { background: rgba(167,139,250,.2); color: #a78bfa; }
    .sidebar-link .icon { stroke: currentColor; }
  </style>
</head>
<body>

<div id="sidebarOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:150;"></div>

<div class="app-wrap">

  <aside class="sidebar">
    <div class="sidebar-header">
      <a href="<?= $_base ?>/" class="sidebar-logo"><span>My</span>Soul</a>
    </div>

    <nav class="sidebar-nav">
      <div class="sidebar-section-title">Управление</div>
      <a href="<?= $_base ?>/admin/index.php"
         class="sidebar-link <?= $_active === 'dashboard' ? 'active' : '' ?>">
        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
        Дашборд
      </a>
      <a href="<?= $_base ?>/admin/courses.php"
         class="sidebar-link <?= $_active === 'courses' ? 'active' : '' ?>">
        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
        Курсы
      </a>
      <a href="<?= $_base ?>/admin/applications.php"
         class="sidebar-link <?= $_active === 'applications' ? 'active' : '' ?>">
        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        Заявки на курсы
        <?php if ($newApps > 0): ?>
          <span class="badge-count"><?= $newApps ?></span>
        <?php endif; ?>
      </a>
      <a href="<?= $_base ?>/admin/landing_requests.php"
         class="sidebar-link <?= $_active === 'landing' ? 'active' : '' ?>">
        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
        Заявки с сайта
        <?php if ($newReqs > 0): ?>
          <span class="badge-count"><?= $newReqs ?></span>
        <?php endif; ?>
      </a>

      <div class="sidebar-section-title">Аккаунт</div>
      <a href="<?= $_base ?>/cabinet/index.php" class="sidebar-link">
        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        Мой кабинет
      </a>
      <a href="<?= $_base ?>/logout.php" class="sidebar-link">
        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
        Выйти
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="sidebar-avatar"><?= mb_strtoupper(mb_substr($user['name'], 0, 1)) ?></div>
        <div>
          <div class="sidebar-user-name"><?= e($user['name']) ?></div>
          <div class="sidebar-user-role">Модератор</div>
        </div>
      </div>
    </div>
  </aside>

  <div class="app-content">
    <div class="app-topbar">
      <div class="d-flex align-center gap-2">
        <button class="mobile-menu-btn" aria-label="Меню">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <span class="topbar-title"><?= isset($pageTitle) ? e($pageTitle) : 'Панель' ?></span>
      </div>
      <div class="topbar-actions">
        <a href="<?= $_base ?>/admin/course_edit.php" class="btn btn-primary btn-sm">
          + Новый курс
        </a>
        <div class="sidebar-avatar" style="cursor:default;background:rgba(167,139,250,.2);color:#a78bfa;">
          <?= mb_strtoupper(mb_substr($user['name'], 0, 1)) ?>
        </div>
      </div>
    </div>

    <main class="page-body">
