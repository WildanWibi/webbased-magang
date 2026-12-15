import Chart from 'chart.js/auto';

document.addEventListener('DOMContentLoaded', () => {
    initMobileNavToggle();
    initDeleteModal();
    initDemoAutofill();
    initSubmitLoadingStates();
    initDashboardCharts();
});

function initMobileNavToggle() {
    const toggleBtn = document.getElementById('mobile-nav-toggle');
    const menu = document.getElementById('mobile-nav-menu');
    if (!toggleBtn || !menu) return;

    const setOpen = (open) => {
        menu.classList.toggle('hidden', !open);
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    toggleBtn.addEventListener('click', () => {
        const isOpen = toggleBtn.getAttribute('aria-expanded') === 'true';
        setOpen(!isOpen);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggleBtn.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            toggleBtn.focus();
        }
    });
}

function initDeleteModal() {
    const modal = document.getElementById('delete-modal');
    const form = document.getElementById('delete-modal-form');
    const nameEl = document.getElementById('delete-modal-name');
    const cancelBtns = document.querySelectorAll('[data-close-delete-modal]');
    const confirmBtn = document.getElementById('delete-modal-confirm');

    if (!modal || !form) return;

    let lastTrigger = null;

    const openModal = (btn) => {
        lastTrigger = btn;
        form.setAttribute('action', btn.dataset.deleteUrl || '');
        if (nameEl) {
            nameEl.textContent = btn.dataset.employeeName || 'pegawai ini';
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

    document.querySelectorAll('[data-delete-trigger]').forEach((btn) => {
        btn.addEventListener('click', () => openModal(btn));
    });

    cancelBtns.forEach((btn) => btn.addEventListener('click', closeModal));

    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeModal();
    });
}

function initDemoAutofill() {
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

function initSubmitLoadingStates() {
    document.querySelectorAll('form[data-loading-submit]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (!btn || btn.disabled) return;
            const loadingText = btn.dataset.loadingText || 'Memproses...';
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-wait');
            btn.textContent = loadingText;
        });
    });
}

function initDashboardCharts() {
    const dataEl = document.getElementById('dashboard-charts-data');
    if (!dataEl) return;

    const chartData = JSON.parse(dataEl.textContent || '{}');

    Chart.defaults.font.family = "'Inter', ui-sans-serif, system-ui, sans-serif";
    Chart.defaults.color = '#5f6360';

    const deptCanvas = document.getElementById('departmentChart');
    if (deptCanvas && chartData.departments) {
        const values = chartData.departments.values || [];
        const maxVal = values.length ? Math.max(...values) : 0;
        const barColors = values.map((val) => (val === maxVal && maxVal > 0 ? '#d92033' : '#002e6e'));

        new Chart(deptCanvas, {
            type: 'bar',
            data: {
                labels: chartData.departments.labels,
                datasets: [
                    {
                        label: 'Jumlah Pegawai',
                        data: values,
                        backgroundColor: barColors,
                        borderRadius: 2,
                        barThickness: 22,
                    },
                ],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0 },
                        grid: { color: '#e6e9ef' },
                        border: { color: '#d8dce2' },
                    },
                    y: {
                        grid: { display: false },
                        border: { color: '#d8dce2' },
                    },
                },
            },
        });
    }

    const statusCanvas = document.getElementById('statusChart');
    if (statusCanvas && chartData.statuses) {
        new Chart(statusCanvas, {
            type: 'doughnut',
            data: {
                labels: chartData.statuses.labels,
                datasets: [
                    {
                        data: chartData.statuses.values,
                        backgroundColor: ['#03214a', '#002e6e', '#d92033'],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            boxWidth: 10,
                            boxHeight: 10,
                            padding: 14,
                            color: '#111111',
                        },
                    },
                },
            },
        });
    }

    const trendCanvas = document.getElementById('hiringTrendChart');
    if (trendCanvas && chartData.hiringTrend) {
        new Chart(trendCanvas, {
            type: 'line',
            data: {
                labels: chartData.hiringTrend.labels,
                datasets: [
                    {
                        label: 'Pegawai Masuk',
                        data: chartData.hiringTrend.values,
                        borderColor: '#002e6e',
                        backgroundColor: 'rgba(0, 46, 110, 0.09)',
                        fill: true,
                        tension: 0.2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#d92033',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0 },
                        grid: { color: '#e6e9ef' },
                        border: { color: '#d8dce2' },
                    },
                    x: {
                        grid: { display: false },
                        border: { color: '#d8dce2' },
                    },
                },
            },
        });
    }
}
