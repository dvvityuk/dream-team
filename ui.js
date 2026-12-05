function showNotification(message, type) {
  const notification = document.createElement('div');
  notification.className = 'notification ' + type;
  notification.textContent = message;
  document.body.appendChild(notification);
  setTimeout(function () {
    notification.classList.add('fade-out');
    setTimeout(function () {
      notification.remove();
    }, 400);
  }, 3200);
}

function escapeHtml(value) {
  return String(value)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function readJson(response) {
  if (response.status === 401) {
    window.location.assign('login.php');
    return Promise.resolve(null);
  }
  return response.json();
}


{
  const sidebar = document.getElementById('sidebar');
  const menuToggle = document.getElementById('menu-toggle');
  if (sidebar && menuToggle) {
    const mobileMenu = window.matchMedia('(max-width: 860px)');
    let swipeStart = null;

    function setMenuOpen(open) {
      sidebar.classList.toggle('open', open);
      menuToggle.setAttribute('aria-expanded', String(open));
      menuToggle.setAttribute('aria-label', open ? 'Закрыть меню' : 'Открыть меню');
      swipeStart = null;
    }

    menuToggle.addEventListener('click', () => setMenuOpen(!sidebar.classList.contains('open')));
    sidebar.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => setMenuOpen(false));
    });
    mobileMenu.addEventListener('change', () => setMenuOpen(false));

    sidebar.addEventListener('pointerdown', event => {
      if (event.pointerType !== 'touch' || !mobileMenu.matches || !sidebar.classList.contains('open')) return;
      swipeStart = event.isPrimary ? { id: event.pointerId, x: event.clientX, y: event.clientY } : null;
    });

    sidebar.addEventListener('pointerup', event => {
      if (swipeStart?.id !== event.pointerId) return;
      const left = swipeStart.x - event.clientX;
      const vertical = Math.abs(event.clientY - swipeStart.y);
      swipeStart = null;
      if (left >= 55 && left >= vertical * 1.5) {
        setMenuOpen(false);
        menuToggle.focus({ preventScroll: true });
      }
    });

    sidebar.addEventListener('pointercancel', () => { swipeStart = null; });
  }
}
