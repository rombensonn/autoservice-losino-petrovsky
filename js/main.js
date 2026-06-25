import { animate, hover, inView, stagger } from 'https://cdn.jsdelivr.net/npm/motion@12.41.0/+esm';

const form = document.querySelector('[data-lead-form]');
const phoneInput = document.querySelector('[data-phone]');
const statusBox = document.querySelector('[data-form-status]');
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const formatPhone = (value) => {
  const digits = value.replace(/\D/g, '').replace(/^8/, '7').slice(0, 11);
  if (!digits) return '';

  const normalized = digits[0] === '7' ? digits : `7${digits}`;
  const parts = [
    normalized.slice(1, 4),
    normalized.slice(4, 7),
    normalized.slice(7, 9),
    normalized.slice(9, 11),
  ];

  let result = '+7';
  if (parts[0]) result += ` (${parts[0]}`;
  if (parts[0]?.length === 3) result += ')';
  if (parts[1]) result += ` ${parts[1]}`;
  if (parts[2]) result += `-${parts[2]}`;
  if (parts[3]) result += `-${parts[3]}`;
  return result;
};

const clearErrors = () => {
  document.querySelectorAll('[data-error-for]').forEach((node) => {
    node.textContent = '';
  });
  document.querySelectorAll('.field.is-invalid, .check-field.is-invalid').forEach((node) => {
    node.classList.remove('is-invalid');
  });
};

const showStatus = (message, type) => {
  if (!statusBox) return;
  statusBox.textContent = message;
  statusBox.className = `form-status form-status--${type}`;
  statusBox.hidden = false;

  if (!prefersReducedMotion) {
    animate(statusBox, { opacity: [0, 1], y: [-8, 0] }, { duration: 0.28, easing: 'ease-out' });
  }
};

const initMotion = () => {
  if (prefersReducedMotion) return;

  animate(
    '.site-header',
    { opacity: [0, 1], y: [-14, 0] },
    { duration: 0.55, easing: [0.22, 1, 0.36, 1] },
  );

  animate(
    '.hero-content > *, .hero-media',
    { opacity: [0, 1], y: [26, 0], filter: ['blur(8px)', 'blur(0px)'] },
    { delay: stagger(0.08), duration: 0.72, easing: [0.22, 1, 0.36, 1] },
  );

  document.querySelectorAll('[data-motion="section"]').forEach((section) => {
    inView(
      section,
      () => {
        animate(
          section,
          { opacity: [0, 1], y: [34, 0] },
          { duration: 0.62, easing: [0.22, 1, 0.36, 1] },
        );

        const children = section.querySelectorAll('[data-motion="card"], .gallery picture');
        if (children.length) {
          animate(
            children,
            { opacity: [0, 1], y: [22, 0], scale: [0.98, 1] },
            { delay: stagger(0.055), duration: 0.5, easing: [0.22, 1, 0.36, 1] },
          );
        }
      },
      { margin: '0px 0px -18% 0px' },
    );
  });

  hover('.button, .mobile-cta a', (element) => {
    animate(element, { scale: 1.035 }, { duration: 0.18 });
    return () => animate(element, { scale: 1 }, { duration: 0.18 });
  });

  hover('.service-card, .steps article, .gallery picture', (element) => {
    animate(element, { y: -6 }, { duration: 0.22, easing: 'ease-out' });
    return () => animate(element, { y: 0 }, { duration: 0.22, easing: 'ease-out' });
  });
};

phoneInput?.addEventListener('input', (event) => {
  event.target.value = formatPhone(event.target.value);
});

document.querySelectorAll('a[href^="#"]').forEach((link) => {
  link.addEventListener('click', (event) => {
    const target = document.querySelector(link.getAttribute('href'));
    if (!target) return;
    event.preventDefault();
    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
});

form?.addEventListener('submit', async (event) => {
  event.preventDefault();
  clearErrors();

  const submit = form.querySelector('button[type="submit"]');
  submit.disabled = true;
  submit.dataset.originalText = submit.dataset.originalText || submit.textContent;
  submit.textContent = 'Отправляем...';
  showStatus('Отправляем заявку...', 'info');

  try {
    const response = await fetch(form.action, {
      method: 'POST',
      body: new FormData(form),
      headers: {
        Accept: 'application/json',
        'X-Requested-With': 'fetch',
      },
    });
    const payload = await response.json();

    if (!response.ok || !payload.ok) {
      Object.entries(payload.errors || {}).forEach(([name, message]) => {
        const error = document.querySelector(`[data-error-for="${name}"]`);
        const field = form.querySelector(`[name="${name}"]`)?.closest('.field, .check-field');
        if (error) error.textContent = message;
        field?.classList.add('is-invalid');
      });
      showStatus(payload.message || 'Проверьте поля формы.', 'error');
      return;
    }

    form.reset();
    showStatus(payload.message, 'success');
  } catch (error) {
    showStatus('Не удалось отправить заявку. Позвоните нам: +7 (980) 003-47-96.', 'error');
  } finally {
    submit.disabled = false;
    submit.textContent = submit.dataset.originalText;
  }
});

initMotion();
