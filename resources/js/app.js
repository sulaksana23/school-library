// Menu di layar kecil menutup saat pengguna mengetuk di luar atau menekan Escape.
const menus = () => document.querySelectorAll('details[data-menu][open]');

document.addEventListener('click', (event) => {
    menus().forEach((menu) => {
        if (!menu.contains(event.target)) menu.removeAttribute('open');
    });

    const reveal = event.target.closest('[data-reveal]');
    if (reveal) {
        const input = document.getElementById(reveal.dataset.reveal);
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        reveal.setAttribute('aria-pressed', String(show));
        reveal.firstElementChild.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    }

    if (event.target.closest('[data-theme-toggle]')) {
        const root = document.documentElement;
        root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
        localStorage.setItem('theme', root.dataset.theme);
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') menus().forEach((menu) => menu.removeAttribute('open'));
});
