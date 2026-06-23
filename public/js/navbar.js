document.addEventListener('DOMContentLoaded', () => {
    const mobileMenu = document.getElementById('mobile-menu');
    const navLinks = document.getElementById('nav-links');

    if (mobileMenu && navLinks) {
        mobileMenu.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });
    }

    const header = document.querySelector('.site-header');
    if (!header) return;

    let suppressHide = false;
    let suppressTimeout = null;

    header.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            suppressHide = true;
            clearTimeout(suppressTimeout);
            suppressTimeout = setTimeout(() => {
                suppressHide = false;
            }, 1000);
        });
    });

    let lastScrollY = window.scrollY;

    window.addEventListener('scroll', () => {
        const currentScrollY = window.scrollY;
        const scrollingDown = currentScrollY > lastScrollY;
        const menuOpen = navLinks && navLinks.classList.contains('active');

        if (scrollingDown && currentScrollY > header.offsetHeight && !menuOpen && !suppressHide) {
            header.classList.add('navbar-hidden');
        } else {
            header.classList.remove('navbar-hidden');
        }

        lastScrollY = currentScrollY;
    }, { passive: true });
});
