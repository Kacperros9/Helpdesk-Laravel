// Toasty: pokazuje powiadomienia wyrenderowane przez serwer (flash z sesji),
// auto-ukrywa po kilku sekundach i pozwala zamknąć krzyżykiem.
(function () {
    const DISPLAY_MS = 4500;
    const ANIM_MS = 400;

    function dismiss(toast) {
        if (toast.dataset.dismissed) return;
        toast.dataset.dismissed = '1';
        toast.classList.remove('show');
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), ANIM_MS);
    }

    function initToast(toast, index) {
        const stagger = index * 120;
        setTimeout(() => toast.classList.add('show'), 60 + stagger);

        const timer = setTimeout(() => dismiss(toast), DISPLAY_MS + stagger);

        const closeBtn = toast.querySelector('.toast-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                clearTimeout(timer);
                dismiss(toast);
            });
        }
    }

    function run() {
        document.querySelectorAll('.toast-container .toast').forEach(initToast);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', run);
    } else {
        run();
    }
})();
