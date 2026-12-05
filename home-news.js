const newsOpen = document.getElementById('home-news-open');

if (newsOpen) {
  const posterView = document.getElementById('home-poster-view');
  const poster = newsOpen.parentElement;
  const news = document.getElementById('home-news');
  const newsText = news.querySelector('[data-news-text]');
  const fullText = newsText?.textContent ?? '';
  let typingFrame = 0;
  const newsTitle = document.getElementById('home-news-title');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  newsOpen.hidden = false;

  function typeNews() {
    if (!newsText || reducedMotion.matches) return;
    const characters = Array.from(fullText);
    const words = fullText.trim().split(/\s+/u).length;
    const duration = words / 210 * 60000;
    const start = performance.now();
    const typed = document.createElement('span');
    typed.setAttribute('aria-hidden', 'true');
    const text = document.createTextNode('');
    typed.append(text);
    const accessibleText = document.createElement('span');
    accessibleText.className = 'home-news-readable';
    accessibleText.textContent = fullText;
    newsText.replaceChildren(accessibleText, typed);

    let written = 0;
    function typeFrame(now) {
      if (reducedMotion.matches) {
        newsText.textContent = fullText;
        return;
      }
      const end = Math.min(characters.length, 1 + Math.floor((now - start) / duration * characters.length));
      if (end > written) {
        text.appendData(characters.slice(written, end).join(''));
        written = end;
      }
      if (written < characters.length) {
        typingFrame = requestAnimationFrame(typeFrame);
      } else {
        newsText.textContent = fullText;
      }
    }

    typingFrame = requestAnimationFrame(typeFrame);
  }

  newsOpen.addEventListener('click', async () => {
    newsOpen.disabled = true;
    if (!reducedMotion.matches && CSS.supports('mask-size', '100% 50%, 100% 50%')) {
      poster.classList.add('home-poster-wipe');
      await poster.animate([
        { maskSize: '100% 50%, 100% 50%' },
        { maskSize: '100% 0%, 100% 0%' }
      ], { duration: 620, easing: 'ease-in-out', fill: 'forwards' }).finished.catch(() => {});
    }
    posterView.hidden = true;
    news.hidden = false;
    newsOpen.setAttribute('aria-expanded', 'true');
    typeNews();
    newsTitle.focus({ preventScroll: true });
    if (!reducedMotion.matches) news.animate({ opacity: [0, 1] }, { duration: 420, easing: 'ease-out' });
  });

  function returnToPoster() {
    cancelAnimationFrame(typingFrame);
    if (newsText) newsText.textContent = fullText;
    news.hidden = true;
    poster.classList.remove('home-poster-wipe');
    poster.getAnimations().forEach(animation => animation.cancel());
    posterView.hidden = false;
    newsOpen.disabled = false;
    newsOpen.setAttribute('aria-expanded', 'false');
    newsOpen.focus();
  }

  news.querySelectorAll('[data-news-back]').forEach(button => {
    button.addEventListener('click', returnToPoster);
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
