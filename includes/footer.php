<?php if (!defined('BASE_URL')) require_once __DIR__ . '/config.php';
$_base = BASE_URL; ?>
<footer class="public-footer">
  <div class="container">
    <div class="footer-inner">
      <div class="footer-brand">
        <a href="<?= $_base ?>/" class="nav-logo"><span>My</span>Soul</a>
        <p>Современная платформа онлайн-обучения&nbsp;по психологии. Помогаем людям лучше понять себя и мир вокруг.</p>
      </div>
      <div class="footer-col">
        <h4>Платформа</h4>
        <a href="<?= $_base ?>/register.php">Регистрация</a>
        <a href="<?= $_base ?>/login.php">Войти</a>
        <a href="<?= $_base ?>/#directions">Направления</a>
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

<script src="<?= $_base ?>/assets/js/main.js"></script>
</body>
</html>
