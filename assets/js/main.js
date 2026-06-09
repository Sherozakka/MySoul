/* ============================================================
   MySoul — Главный JavaScript
   ============================================================ */

(function () {
  'use strict';

  /* ----------------------------------------------------------
     1. Утилиты
  ---------------------------------------------------------- */
  const $ = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];

  /* ----------------------------------------------------------
     2. Модальное окно заявки (главная страница)
  ---------------------------------------------------------- */
  const overlay    = $('#requestModal');
  const modalForm  = $('#requestForm');
  const modalSuccess = $('.modal-success');
  const requestTypeInput = $('#requestType');

  function openModal(type) {
    if (!overlay) return;
    const titles = {
      consultation: {
        icon: '💬',
        title: 'Получить консультацию',
        sub: 'Оставьте контакты — мы свяжемся в течение дня и подберём подходящий формат.'
      },
      free_course: {
        icon: '🎓',
        title: 'Бесплатное обучение',
        sub: 'Оставьте контакты — мы пришлём ссылку на бесплатный вводный урок.'
      }
    };
    const t = titles[type] || titles.consultation;
    const iconEl  = overlay.querySelector('.modal-icon');
    const titleEl = overlay.querySelector('.modal h3');
    const subEl   = overlay.querySelector('.modal-sub');
    if (iconEl)  iconEl.textContent  = t.icon;
    if (titleEl) titleEl.textContent = t.title;
    if (subEl)   subEl.textContent   = t.sub;
    if (requestTypeInput) requestTypeInput.value = type;

    // Сбросить форму и показать её
    if (modalForm)    { modalForm.reset(); modalForm.style.display = ''; }
    if (modalSuccess) { modalSuccess.style.display = 'none'; }
    clearFormErrors(overlay);

    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
    setTimeout(() => overlay.querySelector('input')?.focus(), 350);
  }

  function closeModal() {
    if (!overlay) return;
    overlay.classList.remove('open');
    document.body.style.overflow = '';
  }

  // Открытие по кнопкам
  $$('[data-modal]').forEach(btn => {
    btn.addEventListener('click', () => openModal(btn.dataset.modal));
  });

  // Закрытие
  $('.modal-close', overlay)?.addEventListener('click', closeModal);
  overlay?.addEventListener('click', e => { if (e.target === overlay) closeModal(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

  /* ----------------------------------------------------------
     3. Отправка формы заявки (AJAX)
  ---------------------------------------------------------- */
  modalForm?.addEventListener('submit', async e => {
    e.preventDefault();
    clearFormErrors(overlay);

    const btn = modalForm.querySelector('[type="submit"]');
    setLoading(btn, true);

    const data = new FormData(modalForm);

    try {
      const res  = await fetch(BASE_URL + '/api/submit_request.php', {
        method: 'POST',
        body: data
      });
      const json = await res.json();

      if (json.success) {
        if (modalForm)    modalForm.style.display = 'none';
        if (modalSuccess) modalSuccess.style.display = 'block';
      } else {
        if (json.errors) {
          Object.entries(json.errors).forEach(([field, msg]) => showFieldError(field, msg, overlay));
        } else {
          showToast(json.message || 'Произошла ошибка. Попробуйте ещё раз.', 'error');
        }
      }
    } catch {
      showToast('Ошибка сети. Проверьте соединение и попробуйте ещё раз.', 'error');
    } finally {
      setLoading(btn, false);
    }
  });

  /* ----------------------------------------------------------
     4. Сайдбар (мобильное меню кабинета)
  ---------------------------------------------------------- */
  const sidebar    = $('.sidebar');
  const menuBtn    = $('.mobile-menu-btn');
  const sideOverlay = $('#sidebarOverlay');

  menuBtn?.addEventListener('click', () => {
    sidebar?.classList.toggle('open');
    if (sideOverlay) sideOverlay.style.display = sidebar?.classList.contains('open') ? 'block' : 'none';
  });
  sideOverlay?.addEventListener('click', () => {
    sidebar?.classList.remove('open');
    sideOverlay.style.display = 'none';
  });

  /* ----------------------------------------------------------
     5. Scroll-reveal анимации
  ---------------------------------------------------------- */
  const revealEls = $$('.scroll-reveal');
  if (revealEls.length && 'IntersectionObserver' in window) {
    const obs = new IntersectionObserver((entries) => {
      entries.forEach(en => {
        if (en.isIntersecting) {
          en.target.classList.add('visible');
          obs.unobserve(en.target);
        }
      });
    }, { threshold: 0.12 });
    revealEls.forEach(el => obs.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('visible'));
  }

  /* ----------------------------------------------------------
     6. Стагированная анимация карточек
  ---------------------------------------------------------- */
  $$('[data-stagger]').forEach(container => {
    $$(':scope > *', container).forEach((child, i) => {
      child.style.animationDelay = `${i * 0.08}s`;
      child.classList.add('scroll-reveal');
    });
  });

  /* ----------------------------------------------------------
     7. Navbar: тень при прокрутке
  ---------------------------------------------------------- */
  const pubNav = $('.public-nav');
  if (pubNav) {
    window.addEventListener('scroll', () => {
      pubNav.style.boxShadow = window.scrollY > 10 ? '0 2px 16px rgba(0,0,0,.07)' : '';
    }, { passive: true });
  }

  /* ----------------------------------------------------------
     8. Автоматическое закрытие алертов
  ---------------------------------------------------------- */
  $$('.alert').forEach(alert => {
    if (!alert.dataset.persist) {
      setTimeout(() => {
        alert.style.transition = 'opacity .4s ease, max-height .4s ease';
        alert.style.opacity = '0';
        alert.style.maxHeight = '0';
        alert.style.overflow = 'hidden';
        alert.style.padding = '0';
        alert.style.margin = '0';
      }, 4500);
    }
  });

  /* ----------------------------------------------------------
     9. Подтверждение опасных действий
  ---------------------------------------------------------- */
  $$('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
      if (!confirm(el.dataset.confirm || 'Вы уверены?')) e.preventDefault();
    });
  });

  /* ----------------------------------------------------------
     10. Динамический статус заявки (цвет строки)
  ---------------------------------------------------------- */
  $$('[data-status-color]').forEach(el => {
    const color = el.dataset.statusColor;
    if (color) {
      el.style.color = color;
      el.style.background = color + '1A'; // ~10% opacity
    }
  });

  /* ----------------------------------------------------------
     11. Предпросмотр изображения (формы курса)
  ---------------------------------------------------------- */
  const emojiPicker = $('#emojiPicker');
  const emojiInput  = $('#courseEmoji');
  $$('.emoji-option').forEach(opt => {
    opt.addEventListener('click', () => {
      $$('.emoji-option').forEach(o => o.classList.remove('selected'));
      opt.classList.add('selected');
      if (emojiInput) emojiInput.value = opt.dataset.emoji;
    });
  });

  /* ----------------------------------------------------------
     12. Вспомогательные функции
  ---------------------------------------------------------- */
  function setLoading(btn, state) {
    if (!btn) return;
    btn.disabled = state;
    btn.classList.toggle('btn-loading', state);
  }

  function clearFormErrors(ctx) {
    $$('.field-error', ctx || document).forEach(e => e.remove());
    $$('.form-control.is-invalid', ctx || document).forEach(e => e.classList.remove('is-invalid'));
  }

  function showFieldError(field, msg, ctx) {
    const input = $(`[name="${field}"]`, ctx || document);
    if (!input) return;
    input.classList.add('is-invalid');
    const err = document.createElement('div');
    err.className = 'form-error field-error';
    err.textContent = msg;
    input.parentNode.appendChild(err);
  }

  function showToast(msg, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = msg;
    Object.assign(toast.style, {
      position: 'fixed', bottom: '2rem', right: '2rem',
      background: type === 'error' ? '#B91C1C' : '#059669',
      color: '#fff', padding: '.875rem 1.5rem',
      borderRadius: '12px', boxShadow: '0 4px 20px rgba(0,0,0,.15)',
      fontSize: '.9375rem', fontWeight: '500',
      zIndex: '9999', animation: 'fadeInUp .3s ease',
      maxWidth: '340px'
    });
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
  }

  /* ----------------------------------------------------------
     13. BASE_URL — читаем из meta-тега
  ---------------------------------------------------------- */
  const baseMeta = $('meta[name="base-url"]');
  window.BASE_URL = baseMeta ? baseMeta.content.replace(/\/$/, '') : '';

})();
