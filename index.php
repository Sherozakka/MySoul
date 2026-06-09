<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$_base = BASE_URL;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="base-url" content="<?= $_base ?>">
  <title>MySoul — Онлайн-обучение по психологии</title>
  <meta name="description" content="MySoul — современная платформа онлайн-обучения по психологии. Практические курсы для личностного роста от практикующих специалистов.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="<?= $_base ?>/assets/css/style.css">
</head>
<body>

<!-- ========================================================
     Навигация
======================================================== -->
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

<!-- ========================================================
     Hero
======================================================== -->
<section class="hero">
  <div class="container">
    <div class="hero-inner">
      <div class="hero-content">
        <div class="hero-pill">
          <span class="hero-pill-dot"></span>
          Психологическое образование онлайн
        </div>
        <h1>Откройте путь<br>к <em>себе</em></h1>
        <p class="hero-desc">
          Онлайн-курсы по психологии от практикующих специалистов.
          Развивайтесь в удобном темпе и достигайте внутренней гармонии.
        </p>
        <div class="hero-actions">
          <button class="btn btn-primary btn-lg" data-modal="consultation">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
            Получить консультацию
          </button>
          <button class="btn btn-outline btn-lg" data-modal="free_course">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            Бесплатное обучение
          </button>
        </div>
        <div class="hero-stats">
          <div>
            <span class="hero-stat-num">500+</span>
            <div class="hero-stat-lbl">студентов</div>
          </div>
          <div>
            <span class="hero-stat-num">12</span>
            <div class="hero-stat-lbl">курсов</div>
          </div>
          <div>
            <span class="hero-stat-num">98%</span>
            <div class="hero-stat-lbl">довольных</div>
          </div>
        </div>
      </div>

      <div class="hero-visual">
        <div class="hero-badge-float top-left">
          <span class="hero-badge-icon">🧠</span>
          <div class="hero-badge-txt">
            <strong>Новый урок</strong>
            <span>Самопознание · 15 мин</span>
          </div>
        </div>

        <div class="hero-card-float">
          <div class="hcf-head">
            <div class="hcf-avatar">М</div>
            <div>
              <div class="hcf-name">Мария С.</div>
              <div class="hcf-role">Курс «Путь к себе»</div>
            </div>
          </div>
          <div class="hcf-progress-label">
            <span>Прогресс курса</span>
            <span>65%</span>
          </div>
          <div class="hcf-bar"><div class="hcf-bar-fill"></div></div>
          <div class="hcf-lessons">
            <div class="hcf-lesson done">
              <div class="hcf-lesson-icon">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
              </div>
              <span class="hcf-lesson-text">Урок 1: Знакомство с собой</span>
              <span class="hcf-lesson-badge"><span class="badge badge-green">Готово</span></span>
            </div>
            <div class="hcf-lesson done">
              <div class="hcf-lesson-icon">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
              </div>
              <span class="hcf-lesson-text">Урок 2: Ценности и убеждения</span>
              <span class="hcf-lesson-badge"><span class="badge badge-green">Готово</span></span>
            </div>
            <div class="hcf-lesson">
              <div class="hcf-lesson-icon">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              </div>
              <span class="hcf-lesson-text">Урок 3: Эмоциональные паттерны</span>
              <span class="hcf-lesson-badge"><span class="badge badge-yellow">Сегодня</span></span>
            </div>
          </div>
        </div>

        <div class="hero-badge-float bot-right">
          <span class="hero-badge-icon">⭐</span>
          <div class="hero-badge-txt">
            <strong>Сертификат</strong>
            <span>По итогам курса</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========================================================
     Преимущества
======================================================== -->
<section class="section">
  <div class="container">
    <div class="section-header scroll-reveal">
      <div class="section-pill">Почему MySoul</div>
      <h2 class="section-title">Подход, который работает</h2>
      <p class="section-sub">Мы объединяем науку и практику, чтобы каждый курс приносил реальные изменения в жизни.</p>
    </div>
    <div class="features-grid" data-stagger>
      <div class="feature-card scroll-reveal">
        <div class="feature-icon">
          <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
        </div>
        <h3>Практические инструменты</h3>
        <p>Каждое занятие содержит конкретные техники и упражнения, которые работают в реальной жизни.</p>
      </div>
      <div class="feature-card scroll-reveal">
        <div class="feature-icon">
          <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
        </div>
        <h3>Поддержка сообщества</h3>
        <p>Вы не одни: закрытые группы, чаты поддержки и живое общение с единомышленниками.</p>
      </div>
      <div class="feature-card scroll-reveal">
        <div class="feature-icon">
          <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <h3>Удобный темп</h3>
        <p>Занимайтесь когда удобно — записи доступны, расписание гибкое, нет жёстких дедлайнов.</p>
      </div>
      <div class="feature-card scroll-reveal">
        <div class="feature-icon">
          <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <h3>Результат гарантирован</h3>
        <p>Прозрачные цели курса, отслеживание прогресса и обратная связь от куратора-психолога.</p>
      </div>
      <div class="feature-card scroll-reveal">
        <div class="feature-icon">
          <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
        </div>
        <h3>Сертификат об окончании</h3>
        <p>По завершении курса вы получаете официальный сертификат, подтверждающий ваши знания.</p>
      </div>
      <div class="feature-card scroll-reveal">
        <div class="feature-icon">
          <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
        </div>
        <h3>Персональный подход</h3>
        <p>Каждый студент получает индивидуальную поддержку и рекомендации от специалиста.</p>
      </div>
    </div>
  </div>
</section>

<!-- ========================================================
     Направления
======================================================== -->
<div class="section-alt" id="directions">
  <section class="section">
    <div class="container">
      <div class="section-header scroll-reveal">
        <div class="section-pill">Направления</div>
        <h2 class="section-title">Что вы изучите</h2>
        <p class="section-sub">Три ключевых направления, которые помогут вам жить осознаннее и счастливее.</p>
      </div>

      <div class="directions-grid" data-stagger>
        <div class="direction-card scroll-reveal">
          <span class="dir-icon">🧘</span>
          <h3>Самопознание и рост</h3>
          <p>Исследование ценностей, убеждений и паттернов. Научитесь понимать себя и принимать осознанные решения.</p>
          <span class="tag">Для начинающих</span>
        </div>
        <div class="direction-card scroll-reveal">
          <span class="dir-icon">🌿</span>
          <h3>Эмоциональное здоровье</h3>
          <p>Управление тревогой и стрессом, восстановление ресурсов, техники саморегуляции в сложных ситуациях.</p>
          <span class="tag">Практика</span>
        </div>
        <div class="direction-card scroll-reveal">
          <span class="dir-icon">💛</span>
          <h3>Отношения и коммуникация</h3>
          <p>Построение здоровых границ, ненасильственное общение, разрешение конфликтов и близость без слияния.</p>
          <span class="tag">Популярно</span>
        </div>
      </div>

      <div class="directions-note scroll-reveal">
        <p>Полный каталог курсов с описанием, ценами и расписанием доступен после регистрации</p>
        <a href="<?= $_base ?>/register.php" class="btn btn-primary">Зарегистрироваться бесплатно</a>
      </div>
    </div>
  </section>
</div>

<!-- ========================================================
     CTA-баннер
======================================================== -->
<section class="section">
  <div class="container">
    <div class="cta-banner scroll-reveal">
      <h2>Готовы начать путь к себе?</h2>
      <p>Присоединяйтесь к сотням студентов, которые уже меняют свою жизнь вместе с MySoul</p>
      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
        <a href="<?= $_base ?>/register.php" class="btn btn-white btn-lg">Начать обучение</a>
        <button class="btn btn-lg" style="background:rgba(255,255,255,.15);color:#fff;border-color:rgba(255,255,255,.3);" data-modal="consultation">
          Получить консультацию
        </button>
      </div>
    </div>
  </div>
</section>

<!-- ========================================================
     Футер
======================================================== -->
<footer class="public-footer">
  <div class="container">
    <div class="footer-inner">
      <div class="footer-brand">
        <a href="<?= $_base ?>/" class="nav-logo"><span>My</span>Soul</a>
        <p>Современная платформа онлайн-обучения по психологии. Помогаем людям лучше понять себя и мир вокруг.</p>
      </div>
      <div class="footer-col">
        <h4>Платформа</h4>
        <a href="<?= $_base ?>/register.php">Регистрация</a>
        <a href="<?= $_base ?>/login.php">Войти</a>
        <a href="#directions">Направления</a>
      </div>
      <div class="footer-col">
        <h4>Контакты</h4>
        <a href="mailto:hello@mysoul.ru">hello@mysoul.ru</a>
        <a href="#">+7 800 000-00-00</a>
        <a href="#">Telegram</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> MySoul. Все права защищены.</span>
      <span>Политика конфиденциальности</span>
    </div>
  </div>
</footer>

<!-- ========================================================
     Модальное окно заявки
======================================================== -->
<div class="modal-overlay" id="requestModal" role="dialog" aria-modal="true">
  <div class="modal">
    <button class="modal-close" aria-label="Закрыть">&#x2715;</button>

    <div class="modal-icon">💬</div>
    <h3>Получить консультацию</h3>
    <p class="modal-sub">Оставьте контакты — мы свяжемся в течение дня и подберём подходящий формат.</p>

    <form id="requestForm" novalidate>
      <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
      <input type="hidden" name="request_type" id="requestType" value="consultation">

      <div class="form-group">
        <label>Ваше имя <span class="form-required">*</span></label>
        <input class="form-control" type="text" name="name" placeholder="Введите имя" autocomplete="name">
      </div>
      <div class="form-group">
        <label>Email <span class="form-required">*</span></label>
        <input class="form-control" type="email" name="email" placeholder="example@mail.ru" autocomplete="email">
      </div>
      <div class="form-group">
        <label>Телефон <span class="form-required">*</span></label>
        <input class="form-control" type="tel" name="phone" placeholder="+7 900 000-00-00" autocomplete="tel">
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;margin-top:.5rem;">
        Отправить заявку
      </button>
      <p style="font-size:.8rem;color:var(--gray-400);text-align:center;margin-top:.75rem;">
        Нажимая кнопку, вы соглашаетесь с политикой конфиденциальности
      </p>
    </form>

    <div class="modal-success">
      <div class="success-icon">✓</div>
      <h4>Заявка отправлена!</h4>
      <p>Мы свяжемся с вами в ближайшее время. Спасибо за интерес к MySoul!</p>
    </div>
  </div>
</div>

<script src="<?= $_base ?>/assets/js/main.js"></script>
</body>
</html>
