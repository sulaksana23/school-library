// Menu di layar kecil menutup saat pengguna mengetuk di luar atau menekan Escape.
const menus = () => document.querySelectorAll('details[data-menu][open]');

document.addEventListener('click', (event) => {
    menus().forEach((menu) => {
        if (!menu.contains(event.target)) menu.removeAttribute('open');
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') menus().forEach((menu) => menu.removeAttribute('open'));
});
