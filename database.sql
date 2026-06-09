-- ============================================================
--  MySoul — База данных
--  MySQL 8.4 | Совместима с phpMyAdmin
--  Кодировка: utf8mb4_unicode_ci
-- ============================================================
--  Инструкция по установке:
--  1. Импортируйте этот файл через phpMyAdmin
--  2. Откройте в браузере: http://mysoul.local/setup.php
--  3. Создайте аккаунт администратора
--  4. Удалите setup.php с сервера
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
START TRANSACTION;
SET time_zone = "+03:00";

-- ------------------------------------------------------------
--  База данных
-- ------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `mysoul`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `mysoul`;

-- ------------------------------------------------------------
--  Таблица: roles
-- ------------------------------------------------------------
CREATE TABLE `roles` (
  `id`   INT          NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50)  NOT NULL COMMENT 'Отображаемое название',
  `slug` VARCHAR(50)  NOT NULL COMMENT 'Системное имя (user, admin)',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_roles_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`id`, `name`, `slug`) VALUES
(1, 'Пользователь', 'user'),
(2, 'Модератор',    'admin');

-- ------------------------------------------------------------
--  Таблица: users
-- ------------------------------------------------------------
CREATE TABLE `users` (
  `id`         INT          NOT NULL AUTO_INCREMENT,
  `role_id`    INT          NOT NULL DEFAULT 1,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(150) NOT NULL,
  `phone`      VARCHAR(20)  DEFAULT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_email` (`email`),
  KEY `fk_users_role` (`role_id`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  Таблица: landing_requests (заявки с главной страницы)
-- ------------------------------------------------------------
CREATE TABLE `landing_requests` (
  `id`           INT          NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(100) NOT NULL,
  `email`        VARCHAR(150) NOT NULL,
  `phone`        VARCHAR(20)  NOT NULL,
  `request_type` ENUM('consultation','free_course') NOT NULL DEFAULT 'consultation',
  `status`       ENUM('new','processing','completed')  NOT NULL DEFAULT 'new',
  `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  Таблица: courses
-- ------------------------------------------------------------
CREATE TABLE `courses` (
  `id`                INT            NOT NULL AUTO_INCREMENT,
  `title`             VARCHAR(200)   NOT NULL,
  `slug`              VARCHAR(200)   NOT NULL,
  `short_description` TEXT           DEFAULT NULL,
  `description`       LONGTEXT       DEFAULT NULL,
  `goals`             TEXT           DEFAULT NULL,
  `process`           TEXT           DEFAULT NULL,
  `price`             DECIMAL(10,2)  NOT NULL DEFAULT 0.00,
  `duration`          VARCHAR(100)   DEFAULT NULL,
  `level`             ENUM('beginner','intermediate','advanced') NOT NULL DEFAULT 'beginner',
  `status`            ENUM('active','closed','draft')            NOT NULL DEFAULT 'draft',
  `created_by`        INT            DEFAULT NULL,
  `created_at`        TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_courses_slug` (`slug`),
  KEY `fk_courses_user` (`created_by`),
  CONSTRAINT `fk_courses_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Демо-курсы (created_by = NULL до создания администратора)
INSERT INTO `courses`
  (`title`, `slug`, `short_description`, `description`, `goals`, `process`,
   `price`, `duration`, `level`, `status`, `created_by`)
VALUES
(
  'Путь к себе: основы самопознания',
  'put-k-sebe',
  'Глубокое погружение в психологию личности, исследование ценностей, убеждений и паттернов поведения.',
  'Этот курс — ваш проводник в мире внутреннего исследования. Мы изучим психологические механизмы, которые управляют вашими реакциями, выборами и отношениями. Вы научитесь наблюдать за собой без осуждения, понимать мотивы своих поступков и выстраивать более осознанную жизнь.\n\nКурс создан практикующими психологами и основан на методах когнитивно-поведенческой терапии, гештальт-подхода и позитивной психологии.',
  'Понять свои сильные стороны и зоны роста\nОсознать деструктивные паттерны поведения\nСформулировать личные ценности и приоритеты\nНаучиться принимать осознанные решения\nРазвить навык самонаблюдения',
  '8 онлайн-занятий по 90 минут\nЕжедневные практические упражнения (15–20 мин.)\nДневник самонаблюдения с подсказками\nОбратная связь от куратора-психолога\nЗакрытый чат группы поддержки',
  4500.00, '4 недели', 'beginner', 'active', NULL
),
(
  'Управление тревогой и стрессом',
  'upravlenie-trevogoy',
  'Практические инструменты для снижения тревожности и восстановления эмоционального равновесия.',
  'Тревога и хронический стресс — одни из самых распространённых проблем современного человека. Этот курс даёт конкретные, проверенные инструменты: техники дыхания и телесного расслабления, когнитивные стратегии переработки тревожных мыслей, методы построения режима, который поддерживает нервную систему.\n\nПосле курса вы будете понимать природу своей тревоги и знать, что делать, когда она нарастает.',
  'Снизить уровень хронического стресса\nОсвоить техники быстрой саморегуляции\nПонять природу своей тревоги\nСформировать устойчивые антистресс-стратегии\nУлучшить качество сна и концентрацию',
  '6 онлайн-встреч с психологом\nАудио-медитации и телесные практики\nАнти-тревожный дневник\nЧат поддержки 24/7\nЗапись всех занятий на 3 месяца',
  3900.00, '3 недели', 'beginner', 'active', NULL
),
(
  'Гармония в отношениях',
  'garmoniya-v-otnosheniyah',
  'Курс о построении здоровых и поддерживающих отношений — с собой, близкими и коллегами.',
  'Отношения — зеркало нашего внутреннего мира. На этом курсе мы исследуем стили привязанности, научимся выстраивать границы, вести сложные разговоры и выходить из конфликтов с пониманием, а не обидой.\n\nКурс подходит тем, кто хочет улучшить отношения в паре, с семьёй, в коллективе — или просто стать ближе к самому себе.',
  'Понять свой стиль привязанности\nНаучиться выстраивать и отстаивать личные границы\nОвладеть навыками ненасильственного общения\nВыходить из конфликтов конструктивно\nПостроить близость без слияния',
  '10 онлайн-занятий по 2 часа\nПрактические упражнения в парах или самостоятельно\nРазбор реальных кейсов из жизни участников\nИндивидуальная консультация с психологом\nМатериалы для самостоятельного изучения',
  5900.00, '5 недель', 'intermediate', 'active', NULL
);

-- ------------------------------------------------------------
--  Таблица: application_statuses
-- ------------------------------------------------------------
CREATE TABLE `application_statuses` (
  `id`    INT         NOT NULL AUTO_INCREMENT,
  `name`  VARCHAR(100) NOT NULL,
  `slug`  VARCHAR(50)  NOT NULL,
  `color` VARCHAR(20)  NOT NULL DEFAULT '#6B7280',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_statuses_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `application_statuses` (`id`, `name`, `slug`, `color`) VALUES
(1, 'На рассмотрении',  'pending',         '#F59E0B'),
(2, 'Одобрено',         'approved',        '#10B981'),
(3, 'Отклонено',        'rejected',        '#EF4444'),
(4, 'Ожидает оплаты',   'awaiting_payment','#3B82F6'),
(5, 'Обучение начато',  'in_progress',     '#8B5CF6'),
(6, 'Курс завершён',    'completed',       '#6B7280');

-- ------------------------------------------------------------
--  Таблица: course_applications (заявления на курсы)
-- ------------------------------------------------------------
CREATE TABLE `course_applications` (
  `id`                 INT       NOT NULL AUTO_INCREMENT,
  `user_id`            INT       NOT NULL,
  `course_id`          INT       NOT NULL,
  `status_id`          INT       NOT NULL DEFAULT 1,
  `comment`            TEXT      DEFAULT NULL,
  `payment_request`    TINYINT(1) NOT NULL DEFAULT 0,
  `moderator_response` TEXT      DEFAULT NULL,
  `next_steps`         TEXT      DEFAULT NULL,
  `created_at`         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_app_user`   (`user_id`),
  KEY `fk_app_course` (`course_id`),
  KEY `fk_app_status` (`status_id`),
  CONSTRAINT `fk_app_user`   FOREIGN KEY (`user_id`)   REFERENCES `users`               (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_app_course` FOREIGN KEY (`course_id`) REFERENCES `courses`             (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_app_status` FOREIGN KEY (`status_id`) REFERENCES `application_statuses`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  Таблица: application_history (история изменений заявки)
-- ------------------------------------------------------------
CREATE TABLE `application_history` (
  `id`             INT       NOT NULL AUTO_INCREMENT,
  `application_id` INT       NOT NULL,
  `status_id`      INT       DEFAULT NULL,
  `message`        TEXT      DEFAULT NULL,
  `author_id`      INT       DEFAULT NULL,
  `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_hist_app`    (`application_id`),
  KEY `fk_hist_status` (`status_id`),
  KEY `fk_hist_author` (`author_id`),
  CONSTRAINT `fk_hist_app`    FOREIGN KEY (`application_id`) REFERENCES `course_applications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_hist_status` FOREIGN KEY (`status_id`)      REFERENCES `application_statuses`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_hist_author` FOREIGN KEY (`author_id`)      REFERENCES `users`               (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;
