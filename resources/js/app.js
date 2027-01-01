// Menu di layar kecil menutup saat pengguna mengetuk di luar atau menekan Escape.
const menus = () => document.querySelectorAll('details[data-menu][open]');

document.addEventListener('click', (event) => {
    menus().forEach((menu) => {
        if (!menu.contains(event.target)) menu.removeAttribute('open');
    });

    if (event.target.closest('[data-theme-toggle]')) {
        const root = document.documentElement;
        root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
        localStorage.setItem('theme', root.dataset.theme);
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') menus().forEach((menu) => menu.removeAttribute('open'));
});
