const newsOpen = document.getElementById('home-news-open');

if (newsOpen) {
  const poster = document.getElementById('home-poster-view');
  const news = document.getElementById('home-news');
  const newsBack = document.getElementById('home-news-back');
  const newsTitle = document.getElementById('home-news-title');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  newsOpen.hidden = false;

  newsOpen.addEventListener('click', async () => {
    newsOpen.disabled = true;
    if (!reducedMotion.matches && CSS.supports('mask-size', '100% 50%, 100% 50%')) {
      poster.classList.add('home-poster-wipe');
      await poster.animate([
        { maskSize: '100% 50%, 100% 50%' },
        { maskSize: '100% 0%, 100% 0%' }
      ], { duration: 620, easing: 'ease-in-out', fill: 'forwards' }).finished.catch(() => {});
    }
    poster.hidden = true;
    news.hidden = false;
    newsOpen.setAttribute('aria-expanded', 'true');
    newsTitle.focus({ preventScroll: true });
    if (!reducedMotion.matches) news.animate({ opacity: [0, 1] }, { duration: 420, easing: 'ease-out' });
  });

  newsBack.addEventListener('click', () => {
    news.hidden = true;
    poster.classList.remove('home-poster-wipe');
    poster.getAnimations().forEach(animation => animation.cancel());
    poster.hidden = false;
    newsOpen.disabled = false;
    newsOpen.setAttribute('aria-expanded', 'false');
    newsOpen.focus();
  });
}

const newsForm = document.getElementById('home-news-form');
newsForm?.addEventListener('submit', async event => {
  event.preventDefault();
  const submit = newsForm.querySelector('button[type="submit"]');
  const status = newsForm.querySelector('[role="status"]');
  submit.disabled = true;
  status.textContent = 'Сохранение…';
  try {
    const response = await fetch(newsForm.action, { method: 'POST', body: new FormData(newsForm) });
    const data = await readJson(response);
    if (!data) return;
    status.textContent = response.ok && data.success
      ? 'Новости сохранены.' : data.error || 'Не удалось сохранить новости.';
  } catch (error) {
    status.textContent = 'Не удалось связаться с сервером.';
  } finally {
    submit.disabled = false;
  }
});
