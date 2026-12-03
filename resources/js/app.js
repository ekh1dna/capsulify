document.addEventListener('DOMContentLoaded', function () {
    var root = document.documentElement;
    var themeButtons = document.querySelectorAll('.theme-toggle');
    var shell = document.querySelector('.shell');
    var menuToggle = document.querySelector('.menu-toggle');

    var getCurrentTheme = function () {
        return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    };

    var setTheme = function (theme) {
        root.setAttribute('data-theme', theme);

        try {
            localStorage.setItem('theme', theme);
        } catch (e) {
        }

        themeButtons.forEach(function (button) {
            button.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
            button.textContent = theme === 'dark' ? 'Светлая тема' : 'Тёмная тема';
        });
    };

    setTheme(getCurrentTheme());

    themeButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            setTheme(getCurrentTheme() === 'dark' ? 'light' : 'dark');
        });
    });

    if (shell && menuToggle) {
        menuToggle.addEventListener('click', function () {
            var isOpen = shell.classList.toggle('nav-open');
            menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    var activeModal = null;
    var lastFocusedElement = null;

    var getFocusable = function (modal) {
        return Array.prototype.slice.call(
            modal.querySelectorAll(
                'button:not([disabled]), input:not([disabled]), [href], select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
            )
        );
    };

    var openModal = function (modal, focusTarget) {
        if (!modal) {
            return;
        }

        activeModal = modal;
        lastFocusedElement = document.activeElement;
        modal.hidden = false;
        document.body.classList.add('modal-open');

        if (focusTarget) {
            focusTarget.focus();
        }
    };

    var closeModal = function () {
        if (!activeModal) {
            return;
        }

        activeModal.hidden = true;
        document.body.classList.remove('modal-open');
        activeModal = null;

        if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
            lastFocusedElement.focus();
        }
    };

    var confirmModal = document.getElementById('confirm-modal');
    var confirmTitle = document.getElementById('confirm-title');
    var confirmMessage = document.getElementById('confirm-description');
    var confirmButton = document.querySelector('[data-modal-confirm]');
    var cancelButton = document.querySelector('[data-modal-cancel]');
    var closeButton = document.querySelector('[data-modal-close]');
    var pendingForm = null;

    document.addEventListener('submit', function (event) {
        var form = event.target;

        if (!(form instanceof HTMLFormElement) || !form.dataset.confirm || form.dataset.confirmReady === '1') {
            return;
        }

        event.preventDefault();
        pendingForm = form;

        if (confirmTitle) {
            confirmTitle.textContent = form.dataset.confirmTitle || 'Подтверждение действия';
        }

        if (confirmMessage) {
            confirmMessage.textContent = form.dataset.confirm || 'Вы уверены?';
        }

        if (confirmButton) {
            confirmButton.textContent = form.dataset.confirmSubmit || 'Подтвердить';
        }

        if (cancelButton) {
            cancelButton.textContent = form.dataset.confirmCancel || 'Отмена';
        }

        openModal(confirmModal, cancelButton);
    });

    if (confirmButton) {
        confirmButton.addEventListener('click', function () {
            if (!pendingForm) {
                closeModal();
                return;
            }

            var form = pendingForm;
            pendingForm = null;
            form.dataset.confirmReady = '1';
            closeModal();

            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.submit();
            }
        });
    }

    if (cancelButton) {
        cancelButton.addEventListener('click', function () {
            pendingForm = null;
            closeModal();
        });
    }

    if (closeButton) {
        closeButton.addEventListener('click', function () {
            pendingForm = null;
            closeModal();
        });
    }

    var renameModal = document.getElementById('rename-modal');
    var renameForm = document.getElementById('rename-form');
    var renameInput = document.getElementById('rename-input');
    var renameCancel = document.querySelector('[data-rename-cancel]');
    var renameClose = document.querySelector('[data-rename-close]');

    document.addEventListener('click', function (event) {
        var trigger = event.target.closest ? event.target.closest('[data-rename]') : null;

        if (!trigger) {
            return;
        }

        event.preventDefault();

        if (renameForm) {
            renameForm.action = trigger.getAttribute('data-rename-url') || renameForm.action;
        }

        if (renameInput) {
            renameInput.value = '';
        }

        openModal(renameModal, renameInput);
    });

    if (renameCancel) {
        renameCancel.addEventListener('click', closeModal);
    }

    if (renameClose) {
        renameClose.addEventListener('click', closeModal);
    }

    document.addEventListener('mousedown', function (event) {
        if (activeModal && event.target === activeModal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (!activeModal) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            pendingForm = null;
            closeModal();
            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        var focusable = getFocusable(activeModal);

        if (focusable.length === 0) {
            event.preventDefault();
            return;
        }

        var first = focusable[0];
        var last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
            return;
        }

        if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });

    var toasts = document.querySelectorAll('[data-toast]:not([data-toast-initialized])');

    toasts.forEach(function (toast, index) {
        toast.setAttribute('data-toast-initialized', '1');

        var closeBtn = toast.querySelector('.toast-close');
        var timeoutId = window.setTimeout(function () {
            toast.classList.add('is-hiding');

            window.setTimeout(function () {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 200);
        }, 5000 + index * 250);

        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                window.clearTimeout(timeoutId);

                toast.classList.add('is-hiding');

                window.setTimeout(function () {
                    if (toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 200);
            });
        }
    });
});
