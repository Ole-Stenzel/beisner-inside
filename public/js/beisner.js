// BeisnerINSIDE – kleine Helfer für die Oberfläche. Rechte und Daten liegen auf dem Server.
(() => {
  const app = document.getElementById('app');
  const store = {
    get: k => { try { return localStorage.getItem(k); } catch (e) { return null; } },
    set: (k, v) => { try { localStorage.setItem(k, v); } catch (e) {} },
  };

  if (app) {
    // Menü einklappen (merkt sich der Browser)
    if (store.get('beisner-menu-collapsed') === '1') app.classList.add('collapsed');
    document.getElementById('collapse')?.addEventListener('click', () => {
      app.classList.toggle('collapsed');
      store.set('beisner-menu-collapsed', app.classList.contains('collapsed') ? '1' : '0');
    });
    // Handy: Menü ausfahren
    document.getElementById('burger')?.addEventListener('click', () => app.classList.add('open'));
    document.getElementById('scrim')?.addEventListener('click', () => app.classList.remove('open'));
  }

  // Rückfrage vor dem Löschen: <form data-confirm="Wirklich?">
  document.addEventListener('submit', e => {
    const form = e.target;
    if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) e.preventDefault();
  });

  // Hinweis unten ausblenden
  const toast = document.getElementById('toast');
  if (toast) setTimeout(() => { toast.classList.add('gone'); setTimeout(() => toast.remove(), 400); }, 2200);
})();
