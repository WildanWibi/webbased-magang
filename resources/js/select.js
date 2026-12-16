const CHECK_ICON = `
    <svg class="custom-select-check" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path stroke-linecap="square" stroke-linejoin="miter" d="M3.5 8.5L6.5 11.5L12.5 4.5" />
    </svg>
`;

const CHEVRON_ICON = `
    <svg class="custom-select-chevron" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path stroke-linecap="square" stroke-linejoin="miter" d="M5.5 7.5L10 12L14.5 7.5" />
    </svg>
`;

let activeController = null;
let instanceCounter = 0;

export function initCustomSelects() {
    document.querySelectorAll('select:not([data-native-select])').forEach((select) => {
        if (select.dataset.customSelectInit === 'true') return;
        enhanceSelect(select);
    });

    document.addEventListener('click', (event) => {
        if (!activeController) return;
        const target = event.target;
        if (!activeController.wrapper.contains(target) && !activeController.listbox.contains(target)) {
            activeController.close();
        }
    });

    window.addEventListener('resize', () => activeController?.close());
    window.addEventListener('scroll', (event) => {
        if (activeController && event.target !== activeController.listbox) {
            activeController.close();
        }
    }, true);
}

function enhanceSelect(select) {
    select.dataset.customSelectInit = 'true';
    instanceCounter += 1;

    const listboxId = `custom-select-listbox-${instanceCounter}`;
    const isFullWidth = select.classList.contains('w-full');
    const measuredWidth = Math.ceil(select.getBoundingClientRect().width);
    const hasError = select.classList.contains('border-crimson');

    const wrapper = document.createElement('div');
    wrapper.className = isFullWidth ? 'custom-select w-full' : 'custom-select';
    if (!isFullWidth && measuredWidth > 0) {
        wrapper.style.minWidth = `${Math.max(measuredWidth, 160)}px`;
    }

    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = hasError ? 'custom-select-trigger is-error' : 'custom-select-trigger';
    trigger.setAttribute('role', 'combobox');
    trigger.setAttribute('aria-haspopup', 'listbox');
    trigger.setAttribute('aria-expanded', 'false');
    trigger.setAttribute('aria-controls', listboxId);
    if (select.disabled) trigger.disabled = true;

    const labelEl = document.createElement('span');
    labelEl.className = 'custom-select-label';
    trigger.appendChild(labelEl);
    trigger.insertAdjacentHTML('beforeend', CHEVRON_ICON);

    const listbox = document.createElement('ul');
    listbox.id = listboxId;
    listbox.className = 'custom-select-listbox hidden';
    listbox.setAttribute('role', 'listbox');
    listbox.tabIndex = -1;

    select.parentNode.insertBefore(wrapper, select);
    wrapper.appendChild(select);
    wrapper.appendChild(trigger);
    document.body.appendChild(listbox);

    select.classList.add('custom-select-native');
    select.tabIndex = -1;
    select.setAttribute('aria-hidden', 'true');

    let isOpen = false;
    let highlightedIndex = Math.max(select.selectedIndex, 0);
    let optionEls = [];

    const syncLabel = () => {
        const selected = select.options[select.selectedIndex];
        labelEl.textContent = selected ? selected.textContent.trim() : '';
        labelEl.classList.toggle('is-placeholder', !selected || selected.value === '');
    };

    const setHighlight = (index) => {
        if (!optionEls.length) return;
        const clamped = (index + optionEls.length) % optionEls.length;
        highlightedIndex = clamped;
        optionEls.forEach((el, idx) => {
            el.classList.toggle('is-highlighted', idx === clamped);
        });
        optionEls[clamped]?.scrollIntoView({ block: 'nearest' });
    };

    const buildOptions = () => {
        listbox.innerHTML = '';
        optionEls = Array.from(select.options).map((opt, idx) => {
            const li = document.createElement('li');
            const isSelected = idx === select.selectedIndex;
            li.className = 'custom-select-option';
            li.setAttribute('role', 'option');
            li.setAttribute('aria-selected', isSelected ? 'true' : 'false');
            li.dataset.index = String(idx);

            const textSpan = document.createElement('span');
            textSpan.className = 'truncate';
            textSpan.textContent = opt.textContent.trim();
            li.appendChild(textSpan);

            if (isSelected) {
                li.insertAdjacentHTML('beforeend', CHECK_ICON);
            }

            li.addEventListener('mouseenter', () => setHighlight(idx));
            li.addEventListener('mousedown', (event) => {
                event.preventDefault();
                choose(idx);
            });

            listbox.appendChild(li);
            return li;
        });
    };

    const positionListbox = () => {
        const rect = trigger.getBoundingClientRect();
        const gap = 4;
        const maxHeight = 256;
        const spaceBelow = window.innerHeight - rect.bottom - gap - 8;
        const spaceAbove = rect.top - gap - 8;

        const menuWidth = Math.max(rect.width, 160);
        const left = Math.max(8, Math.min(rect.left, window.innerWidth - menuWidth - 8));
        listbox.style.width = `${menuWidth}px`;
        listbox.style.left = `${left}px`;

        const openUpward = spaceBelow < 160 && spaceAbove > spaceBelow;
        const available = Math.min(maxHeight, Math.max(120, openUpward ? spaceAbove : spaceBelow));
        listbox.style.maxHeight = `${available}px`;

        if (openUpward) {
            listbox.style.top = 'auto';
            listbox.style.bottom = `${window.innerHeight - rect.top + gap}px`;
        } else {
            listbox.style.bottom = 'auto';
            listbox.style.top = `${rect.bottom + gap}px`;
        }
    };

    const open = () => {
        if (isOpen || trigger.disabled) return;
        if (activeController && activeController !== controller) {
            activeController.close();
        }
        buildOptions();
        positionListbox();
        listbox.classList.remove('hidden');
        wrapper.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');
        isOpen = true;
        activeController = controller;
        setHighlight(Math.max(select.selectedIndex, 0));
    };

    const close = (restoreFocus = false) => {
        if (!isOpen) return;
        listbox.classList.add('hidden');
        wrapper.classList.remove('is-open');
        trigger.setAttribute('aria-expanded', 'false');
        isOpen = false;
        if (activeController === controller) {
            activeController = null;
        }
        if (restoreFocus) {
            trigger.focus();
        }
    };

    const choose = (index) => {
        if (select.selectedIndex !== index) {
            select.selectedIndex = index;
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }
        trigger.classList.remove('is-error');
        syncLabel();
        close(true);
    };

    const controller = { wrapper, listbox, close };

    trigger.addEventListener('click', () => (isOpen ? close() : open()));

    trigger.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowDown') {
            event.preventDefault();
            isOpen ? setHighlight(highlightedIndex + 1) : open();
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            isOpen ? setHighlight(highlightedIndex - 1) : open();
        } else if (event.key === 'Enter' || event.key === ' ') {
            if (isOpen) {
                event.preventDefault();
                choose(highlightedIndex);
            } else {
                event.preventDefault();
                open();
            }
        } else if (event.key === 'Escape' && isOpen) {
            event.preventDefault();
            close(true);
        } else if (event.key === 'Tab' && isOpen) {
            close();
        }
    });

    select.addEventListener('change', syncLabel);
    select.addEventListener('invalid', (event) => {
        event.preventDefault();
        trigger.classList.add('is-error');
        if (!activeController) {
            trigger.focus();
            open();
        }
    });

    if (select.id) {
        const externalLabel = document.querySelector(`label[for="${CSS.escape(select.id)}"]`);
        if (externalLabel) {
            const labelId = externalLabel.id || `${listboxId}-label`;
            const valueId = `${listboxId}-value`;
            externalLabel.id = labelId;
            labelEl.id = valueId;
            trigger.setAttribute('aria-labelledby', `${labelId} ${valueId}`);
            externalLabel.addEventListener('click', (event) => {
                event.preventDefault();
                trigger.focus();
                open();
            });
        }
    }

    syncLabel();
}
