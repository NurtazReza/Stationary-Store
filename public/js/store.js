(() => {
  const root = document.documentElement;
  const saved = localStorage.getItem('shbd-theme');
  if (saved === 'dark' || saved === 'light') root.dataset.theme = saved;
  document.querySelectorAll('.theme-toggle').forEach(button => {
    const paint = () => button.textContent = root.dataset.theme === 'dark' ? '☼' : '◐';
    paint();
    button.addEventListener('click', () => {
      root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
      localStorage.setItem('shbd-theme', root.dataset.theme);
      paint();
    });
  });
})();
