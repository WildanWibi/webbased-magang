export function initMobileNavToggle() {
    const toggleBtn = document.getElementById('mobile-nav-toggle');
    const menu = document.getElementById('mobile-nav-menu');
    if (!toggleBtn || !menu) return;

    const setOpen = (open) => {
        menu.classList.toggle('hidden', !open);
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    toggleBtn.addEventListener('click', () => {
        setOpen(toggleBtn.getAttribute('aria-expanded') !== 'true');
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggleBtn.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            toggleBtn.focus();
        }
    });
}

export function initDeleteModal() {
    const modal = document.getElementById('delete-modal');
    const form = document.getElementById('delete-modal-form');
    const nameEl = document.getElementById('delete-modal-name');
    const confirmBtn = document.getElementById('delete-modal-confirm');

    if (!modal || !form) return;

    let lastTrigger = null;

    const openModal = (trigger) => {
        lastTrigger = trigger;
        form.setAttribute('action', trigger.dataset.deleteUrl || '');
        if (nameEl) {
            nameEl.textContent = trigger.dataset.deleteLabel || 'item ini';
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        confirmBtn?.focus();
    };

    const closeModal = () => {
        if (modal.classList.contains('hidden')) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        lastTrigger?.focus();
    };

    document.querySelectorAll('[data-delete-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => openModal(trigger));
    });

    document.querySelectorAll('[data-close-delete-modal]').forEach((btn) => {
        btn.addEventListener('click', closeModal);
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeModal();
    });
}

export function initDemoAutofill() {
    const fillBtn = document.getElementById('fill-demo-credentials');
    if (!fillBtn) return;

    fillBtn.addEventListener('click', () => {
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        if (emailInput) emailInput.value = 'admin@indoprima.co.id';
        if (passwordInput) passwordInput.value = 'password123';
        emailInput?.focus();
    });
}

export function initSubmitLoadingStates() {
    document.querySelectorAll('form[data-loading-submit]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (!btn || btn.disabled) return;
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-wait');
            btn.textContent = btn.dataset.loadingText || 'Memproses...';
        });
    });
}
