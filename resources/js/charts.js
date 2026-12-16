import Chart from 'chart.js/auto';

const PALETTE = {
    ink: '#111111',
    muted: '#5f6360',
    navyDeep: '#03214a',
    navy: '#002e6e',
    navyTint: 'rgba(0, 46, 110, 0.09)',
    crimson: '#d92033',
    success: '#166534',
    white: '#ffffff',
    grid: '#e6e9ef',
    border: '#d8dce2',
};

const EMPLOYMENT_COLORS = [PALETTE.navyDeep, PALETTE.navy, PALETTE.crimson];
const PROJECT_COLORS = [PALETTE.muted, PALETTE.navy, PALETTE.success, PALETTE.crimson];

const FILTER_LABELS = {
    departemen: 'Departemen',
    status: 'Status',
    gender: 'Jenis Kelamin',
    tahun: 'Tahun Masuk',
    projectStatus: 'PIC Project',
    deptProjectStatus: 'Status Project',
};

const EMPLOYMENT_BADGE_CLASSES = {
    Tetap: 'border-steel/30 bg-steel-soft text-steel',
    Kontrak: 'border-[#92400e]/30 bg-[#fef3c7] text-[#92400e]',
    Magang: 'border-[#166534]/30 bg-[#dcfce7] text-[#166534]',
};

const INTEGER_AXIS = {
    beginAtZero: true,
    ticks: { stepSize: 1, precision: 0 },
    grid: { color: PALETTE.grid },
    border: { color: PALETTE.border },
};

const CATEGORY_AXIS = {
    grid: { display: false },
    border: { color: PALETTE.border },
};

const rupiahFormatter = new Intl.NumberFormat('id-ID');

export function initDashboardCharts() {
    const dataEl = document.getElementById('dashboard-charts-data');
    if (!dataEl) return;

    const data = JSON.parse(dataEl.textContent || '{}');
    Chart.defaults.font.family = "'Inter', ui-sans-serif, system-ui, sans-serif";
    Chart.defaults.color = PALETTE.muted;

    if (data.mode === 'global' && data.records) {
        initGlobalDashboard(data);
    } else if (data.mode === 'department') {
        initDepartmentDashboard(data);
    }
}

function initGlobalDashboard(data) {
    const { employees, projects, activeDepartments, totalDepartments } = data.records;
    const baseDeptLabels = data.departments?.labels || [];
    const baseStatusLabels = data.statuses?.labels || [];
    const baseYearLabels = (data.hiringTrend?.labels || []).map(String);
    const baseProjectLabels = data.projects?.labels || [];

    const filters = {
        departemen: null,
        status: null,
        gender: null,
        tahun: null,
        projectStatus: null,
    };

    const toggleFilter = (key, value) => {
        filters[key] = filters[key] === value ? null : value;
        apply();
    };

    const resetFilters = () => {
        Object.keys(filters).forEach((key) => {
            filters[key] = null;
        });
        apply();
    };

    const deptChart = createBarChart('departmentChart', data.departments, {
        label: 'Jumlah Pegawai',
        colors: departmentColors(baseDeptLabels, data.departments?.values || [], null),
        horizontal: true,
        barThickness: 22,
        onSelect: (label) => toggleFilter('departemen', label),
    });

    const statusChart = createDoughnutChart('statusChart', data.statuses, EMPLOYMENT_COLORS, (label) => {
        toggleFilter('status', label);
    });

    const projectChart = createDoughnutChart('projectStatusChart', data.projects, PROJECT_COLORS, (label) => {
        toggleFilter('projectStatus', label);
    });

    const trendChart = createLineChart('hiringTrendChart', {
        labels: baseYearLabels,
        values: data.hiringTrend?.values || [],
    }, 'Pegawai Masuk', (label) => {
        toggleFilter('tahun', String(label));
    });

    document.querySelectorAll('[data-filter-gender]').forEach((btn) => {
        btn.addEventListener('click', () => toggleFilter('gender', btn.dataset.filterGender));
    });

    const filterEmployees = (excludeKey = null) => {
        const picIdsForStatus = excludeKey !== 'projectStatus' && filters.projectStatus
            ? new Set(projects.filter((p) => p.status === filters.projectStatus && p.picId).map((p) => p.picId))
            : null;

        return employees.filter((emp) => {
            if (excludeKey !== 'departemen' && filters.departemen && emp.departemen !== filters.departemen) return false;
            if (excludeKey !== 'status' && filters.status && emp.status !== filters.status) return false;
            if (excludeKey !== 'gender' && filters.gender && emp.gender !== filters.gender) return false;
            if (excludeKey !== 'tahun' && filters.tahun && emp.tahun !== filters.tahun) return false;
            if (picIdsForStatus && !picIdsForStatus.has(emp.id)) return false;
            return true;
        });
    };

    const filterProjects = (excludeKey = null) => {
        const hasEmployeeSlice = Boolean(filters.status || filters.gender || filters.tahun);
        const matchingEmpIds = hasEmployeeSlice
            ? new Set(filterEmployees('projectStatus').map((emp) => emp.id))
            : null;

        return projects.filter((prj) => {
            if (filters.departemen && prj.departemen !== filters.departemen) return false;
            if (excludeKey !== 'projectStatus' && filters.projectStatus && prj.status !== filters.projectStatus) return false;
            if (matchingEmpIds && (!prj.picId || !matchingEmpIds.has(prj.picId))) return false;
            return true;
        });
    };

    const apply = () => {
        const hasAnyFilter = Object.values(filters).some(Boolean);
        const matchedEmployees = filterEmployees();
        const matchedProjects = filterProjects();

        // Each chart excludes its own dimension so users can switch selections directly like Power BI.
        if (deptChart) {
            const deptValues = countByLabels(filterEmployees('departemen'), 'departemen', baseDeptLabels);
            deptChart.data.datasets[0].data = deptValues;
            deptChart.data.datasets[0].backgroundColor = departmentColors(baseDeptLabels, deptValues, filters.departemen);
            deptChart.update();
        }

        if (statusChart) {
            statusChart.data.datasets[0].data = countByLabels(filterEmployees('status'), 'status', baseStatusLabels);
            statusChart.data.datasets[0].backgroundColor = highlightColors(baseStatusLabels, EMPLOYMENT_COLORS, filters.status);
            statusChart.update();
        }

        if (projectChart) {
            projectChart.data.datasets[0].data = countByLabels(filterProjects('projectStatus'), 'status', baseProjectLabels);
            projectChart.data.datasets[0].backgroundColor = highlightColors(baseProjectLabels, PROJECT_COLORS, filters.projectStatus);
            projectChart.update();
        }

        if (trendChart) {
            const yearValues = countByLabels(filterEmployees('tahun'), 'tahun', baseYearLabels);
            const dataset = trendChart.data.datasets[0];
            dataset.data = yearValues;
            dataset.pointRadius = baseYearLabels.map((yr) => (!filters.tahun ? 4 : yr === filters.tahun ? 7 : 3));
            dataset.pointBackgroundColor = baseYearLabels.map((yr) => (
                !filters.tahun || yr === filters.tahun ? PALETTE.crimson : dimHex(PALETTE.muted, 0.45)
            ));
            trendChart.update();
        }

        updateGlobalKpis({
            employees: matchedEmployees,
            genderEmployees: filterEmployees('gender'),
            projects: matchedProjects,
            hasAnyFilter,
            activeDepartments,
            totalDepartments,
            selectedGender: filters.gender,
        });

        renderRecentEmployees(matchedEmployees, hasAnyFilter);
        renderFilterBar(filters, toggleFilter, resetFilters);
    };
}

function initDepartmentDashboard(data) {
    const baseStatusLabels = data.departmentStatuses?.labels || [];
    const baseProjectLabels = data.departmentProjects?.labels || [];
    const filters = { status: null, deptProjectStatus: null };

    const employeeRows = Array.from(document.querySelectorAll('[data-dept-employee-row]')).map((row) => ({
        row,
        id: row.dataset.empId || '',
        status: row.dataset.empStatus || '',
        aktif: row.dataset.empActive === '1',
        gaji: Number(row.dataset.empSalary || 0),
    }));

    const projectRows = Array.from(document.querySelectorAll('[data-dept-project-row]')).map((row) => ({
        row,
        status: row.dataset.projectStatus || '',
        picId: row.dataset.projectPicId || '',
    }));

    const empEmpty = document.getElementById('dept-employee-filter-empty');
    const prjEmpty = document.getElementById('dept-project-filter-empty');

    const toggleFilter = (key, value) => {
        filters[key] = filters[key] === value ? null : value;
        apply();
    };

    const resetFilters = () => {
        filters.status = null;
        filters.deptProjectStatus = null;
        apply();
    };

    const statusChart = createDoughnutChart('deptStatusChart', data.departmentStatuses, EMPLOYMENT_COLORS, (label) => {
        toggleFilter('status', label);
    });

    const projectChart = createDoughnutChart('deptProjectChart', data.departmentProjects, PROJECT_COLORS, (label) => {
        toggleFilter('deptProjectStatus', label);
    });

    const filterEmployees = (excludeStatus = false) => {
        const picIds = filters.deptProjectStatus
            ? new Set(projectRows.filter((p) => p.status === filters.deptProjectStatus && p.picId).map((p) => p.picId))
            : null;

        return employeeRows.filter((emp) => {
            if (!excludeStatus && filters.status && emp.status !== filters.status) return false;
            if (picIds && !picIds.has(emp.id)) return false;
            return true;
        });
    };

    const filterProjects = (excludeStatus = false) => {
        const empIds = filters.status
            ? new Set(employeeRows.filter((e) => e.status === filters.status).map((e) => e.id))
            : null;

        return projectRows.filter((prj) => {
            if (!excludeStatus && filters.deptProjectStatus && prj.status !== filters.deptProjectStatus) return false;
            if (empIds && (!prj.picId || !empIds.has(prj.picId))) return false;
            return true;
        });
    };

    const apply = () => {
        const hasAnyFilter = Boolean(filters.status || filters.deptProjectStatus);
        const matchedEmployees = filterEmployees(false);
        const matchedProjects = filterProjects(false);
        const matchedEmpSet = new Set(matchedEmployees);
        const matchedPrjSet = new Set(matchedProjects);

        if (statusChart) {
            statusChart.data.datasets[0].data = countByLabels(filterEmployees(true), 'status', baseStatusLabels);
            statusChart.data.datasets[0].backgroundColor = highlightColors(baseStatusLabels, EMPLOYMENT_COLORS, filters.status);
            statusChart.update();
        }

        if (projectChart) {
            projectChart.data.datasets[0].data = countByLabels(filterProjects(true), 'status', baseProjectLabels);
            projectChart.data.datasets[0].backgroundColor = highlightColors(baseProjectLabels, PROJECT_COLORS, filters.deptProjectStatus);
            projectChart.update();
        }

        const total = matchedEmployees.length;
        const active = matchedEmployees.filter((e) => e.aktif).length;
        const totalPayroll = matchedEmployees.reduce((sum, e) => sum + e.gaji, 0);
        const avgSalary = total > 0 ? Math.round(totalPayroll / total) : 0;
        const ongoing = matchedProjects.filter((p) => p.status === 'Ongoing').length;
        const done = matchedProjects.filter((p) => p.status === 'Done').length;

        setText('dept-total-employees', String(total));
        setText('dept-active-employees', String(active));
        setText('dept-inactive-meta', `${total - active} non-aktif`);
        setText('dept-avg-salary', `Rp ${formatRupiah(avgSalary)}`);
        setText('dept-total-payroll', `Total Rp ${formatRupiah(totalPayroll)}`);
        setText('dept-ongoing-projects', String(ongoing));
        setText('dept-project-meta', `Ongoing, ${done} Done (Total ${matchedProjects.length})`);

        employeeRows.forEach((emp) => emp.row.classList.toggle('hidden', !matchedEmpSet.has(emp)));
        empEmpty?.classList.toggle('hidden', !(hasAnyFilter && employeeRows.length > 0 && matchedEmployees.length === 0));

        projectRows.forEach((prj) => prj.row.classList.toggle('hidden', !matchedPrjSet.has(prj)));
        prjEmpty?.classList.toggle('hidden', !(hasAnyFilter && projectRows.length > 0 && matchedProjects.length === 0));

        renderFilterBar(filters, toggleFilter, resetFilters);
    };
}

function updateGlobalKpis({ employees, genderEmployees, projects, hasAnyFilter, activeDepartments, totalDepartments, selectedGender }) {
    const total = employees.length;
    const active = employees.filter((e) => e.aktif).length;
    const inactive = total - active;
    const activePct = total > 0 ? Math.round((active / total) * 100) : 0;

    const perm = employees.filter((e) => e.status === 'Tetap').length;
    const contract = employees.filter((e) => e.status === 'Kontrak').length;
    const intern = employees.filter((e) => e.status === 'Magang').length;
    const permPct = total > 0 ? Math.round((perm / total) * 100) : 0;
    const contractPct = total > 0 ? Math.round((contract / total) * 100) : 0;
    const internPct = total > 0 ? Math.max(0, 100 - permPct - contractPct) : 0;

    const genderTotal = genderEmployees.length;
    const male = genderEmployees.filter((e) => e.gender === 'Laki-laki').length;
    const female = genderEmployees.filter((e) => e.gender === 'Perempuan').length;
    const malePct = genderTotal > 0 ? Math.round((male / genderTotal) * 100) : 0;
    const femalePct = genderTotal > 0 ? 100 - malePct : 0;

    const deptTallies = new Map();
    employees.forEach((e) => deptTallies.set(e.departemen, (deptTallies.get(e.departemen) || 0) + 1));
    let topDept = '-';
    let topDeptCount = 0;
    deptTallies.forEach((count, name) => {
        if (count > topDeptCount) {
            topDept = name;
            topDeptCount = count;
        }
    });

    const totalPayroll = employees.reduce((sum, e) => sum + e.gaji, 0);
    const avgSalary = total > 0 ? Math.round(totalPayroll / total) : 0;

    const ongoing = projects.filter((p) => p.status === 'Ongoing').length;
    const done = projects.filter((p) => p.status === 'Done').length;

    setText('total-employees', String(total));
    setText('active-pct', `${activePct}% Aktif`);
    setWidth('perm-bar', `${permPct}%`);
    setWidth('contract-bar', `${contractPct}%`);
    setWidth('intern-bar', `${internPct}%`);
    setText('perm-count', String(perm));
    setText('contract-count', String(contract));
    setText('intern-count', String(intern));

    setText('active-employees', String(active));
    setText('active-meta', `Pegawai aktif, ${inactive} non-aktif`);

    setText('department-count', String(hasAnyFilter ? deptTallies.size : activeDepartments));
    setText('department-meta', total > 0
        ? `Dari ${totalDepartments} unit, terbesar ${topDept} (${topDeptCount})`
        : `Dari ${totalDepartments} unit, tidak ada data cocok`);

    setText('ongoing-projects', String(ongoing));
    setText('project-meta', `Ongoing, ${done} Done (Total ${projects.length})`);

    setText('gender-ratio-text', `${male}L / ${female}P`);
    setText('male-label', `${male} (${malePct}%)`);
    setText('female-label', `${female} (${femalePct}%)`);

    document.querySelectorAll('[data-filter-gender]').forEach((el) => {
        const gender = el.dataset.filterGender;
        const isDimmed = Boolean(selectedGender && selectedGender !== gender);
        el.classList.toggle('opacity-30', isDimmed);
        if (!el.hasAttribute('data-filter-gender-label')) {
            el.style.width = `${gender === 'Laki-laki' ? malePct : femalePct}%`;
        }
    });

    setText('salary-summary', `Rata-rata gaji pokok: Rp ${formatRupiah(avgSalary)} (Total Rp ${formatRupiah(totalPayroll)}/bln)`);
}

function renderRecentEmployees(employees, hasAnyFilter) {
    const tbody = document.getElementById('dashboard-recent-tbody');
    if (!tbody) return;

    const rows = employees.slice(0, 5);
    setText('recent-subtitle', hasAnyFilter
        ? `Menampilkan ${rows.length} dari ${employees.length} pegawai sesuai filter.`
        : '5 entri terakhir yang ditambahkan ke direktori.');

    tbody.replaceChildren();

    if (rows.length === 0) {
        const tr = document.createElement('tr');
        const td = document.createElement('td');
        td.colSpan = 5;
        td.className = 'px-6 py-8 text-center text-sm text-muted';
        td.textContent = 'Tidak ada pegawai yang cocok dengan kombinasi filter saat ini.';
        tr.appendChild(td);
        tbody.appendChild(tr);
        return;
    }

    rows.forEach((emp) => {
        const tr = document.createElement('tr');
        tr.className = 'transition-colors hover:bg-paper/60';

        const nipTd = document.createElement('td');
        nipTd.className = 'whitespace-nowrap px-6 py-3 font-mono text-xs text-muted';
        nipTd.textContent = emp.nip;

        const nameTd = document.createElement('td');
        nameTd.className = 'whitespace-nowrap px-6 py-3';
        const nameLink = document.createElement('a');
        nameLink.href = emp.showUrl;
        nameLink.className = 'font-semibold text-ink hover:text-crimson hover:underline';
        nameLink.textContent = emp.nama;
        const roleDiv = document.createElement('div');
        roleDiv.className = 'text-xs text-muted';
        roleDiv.textContent = emp.jabatan;
        nameTd.append(nameLink, roleDiv);

        const deptTd = document.createElement('td');
        deptTd.className = 'whitespace-nowrap px-6 py-3';
        if (emp.deptUrl) {
            const deptLink = document.createElement('a');
            deptLink.href = emp.deptUrl;
            deptLink.className = 'text-steel hover:underline';
            deptLink.textContent = emp.departemen;
            deptTd.appendChild(deptLink);
        } else {
            deptTd.textContent = emp.departemen;
        }

        const statusTd = document.createElement('td');
        statusTd.className = 'whitespace-nowrap px-6 py-3';
        const badge = document.createElement('span');
        const tone = EMPLOYMENT_BADGE_CLASSES[emp.status] || 'border-hairline bg-paper text-muted';
        badge.className = `inline-block rounded-xs border px-2 py-0.5 text-xs font-semibold ${tone}`;
        badge.textContent = emp.status;
        statusTd.appendChild(badge);

        const dateTd = document.createElement('td');
        dateTd.className = 'whitespace-nowrap px-6 py-3 text-right font-mono text-xs tabular-nums text-muted';
        dateTd.textContent = emp.masuk;

        tr.append(nipTd, nameTd, deptTd, statusTd, dateTd);
        tbody.appendChild(tr);
    });
}

function renderFilterBar(filters, onToggle, onReset) {
    const bar = document.getElementById('dashboard-filter-bar');
    const chips = document.getElementById('dashboard-filter-chips');
    const resetBtn = document.getElementById('dashboard-filter-reset');
    if (!bar || !chips) return;

    const entries = Object.entries(filters).filter(([, value]) => Boolean(value));
    chips.replaceChildren();

    if (entries.length === 0) {
        bar.classList.add('hidden');
        bar.classList.remove('flex');
        return;
    }

    entries.forEach(([key, value]) => {
        const chip = document.createElement('button');
        chip.type = 'button';
        chip.className = 'inline-flex cursor-pointer items-center gap-1.5 rounded-xs border border-navy-deep/25 bg-navy-deep px-2.5 py-1 text-xs font-medium text-white transition-colors hover:bg-crimson';
        chip.setAttribute('aria-label', `Hapus filter ${FILTER_LABELS[key] || key}: ${value}`);
        chip.textContent = `${FILTER_LABELS[key] || key}: ${value} ×`;
        chip.addEventListener('click', () => onToggle(key, value));
        chips.appendChild(chip);
    });

    if (resetBtn) {
        resetBtn.onclick = onReset;
    }

    bar.classList.remove('hidden');
    bar.classList.add('flex');
}

function createBarChart(canvasId, series, { label, colors, horizontal = false, barThickness, onSelect }) {
    const canvas = document.getElementById(canvasId);
    if (!canvas || !series) return null;

    return new Chart(canvas, {
        type: 'bar',
        data: {
            labels: [...series.labels],
            datasets: [
                {
                    label,
                    data: [...series.values],
                    backgroundColor: colors,
                    borderRadius: 2,
                    barThickness,
                },
            ],
        },
        options: {
            indexAxis: horizontal ? 'y' : 'x',
            responsive: true,
            maintainAspectRatio: false,
            onHover: setPointerCursor,
            onClick: (_, elements, chart) => {
                if (!elements.length || !onSelect) return;
                onSelect(chart.data.labels[elements[0].index]);
            },
            plugins: { legend: { display: false } },
            scales: {
                x: horizontal ? INTEGER_AXIS : CATEGORY_AXIS,
                y: horizontal ? CATEGORY_AXIS : INTEGER_AXIS,
            },
        },
    });
}

function createDoughnutChart(canvasId, series, colors, onSelect) {
    const canvas = document.getElementById(canvasId);
    if (!canvas || !series) return null;

    return new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: [...series.labels],
            datasets: [
                {
                    data: [...series.values],
                    backgroundColor: [...colors],
                    borderWidth: 2,
                    borderColor: PALETTE.white,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '64%',
            onHover: setPointerCursor,
            onClick: (_, elements, chart) => {
                if (!elements.length || !onSelect) return;
                onSelect(chart.data.labels[elements[0].index]);
            },
            plugins: {
                legend: {
                    position: 'right',
                    onHover: (event) => {
                        if (event.native?.target) event.native.target.style.cursor = 'pointer';
                    },
                    onLeave: (event) => {
                        if (event.native?.target) event.native.target.style.cursor = 'default';
                    },
                    onClick: (_, legendItem) => {
                        if (onSelect) onSelect(legendItem.text);
                    },
                    labels: { boxWidth: 10, boxHeight: 10, padding: 12, color: PALETTE.ink },
                },
            },
        },
    });
}

function createLineChart(canvasId, series, label, onSelect) {
    const canvas = document.getElementById(canvasId);
    if (!canvas || !series) return null;

    return new Chart(canvas, {
        type: 'line',
        data: {
            labels: [...series.labels],
            datasets: [
                {
                    label,
                    data: [...series.values],
                    borderColor: PALETTE.navy,
                    backgroundColor: PALETTE.navyTint,
                    fill: true,
                    tension: 0.2,
                    pointRadius: 4,
                    pointHoverRadius: 7,
                    pointBackgroundColor: PALETTE.crimson,
                    pointBorderColor: PALETTE.white,
                    pointBorderWidth: 2,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            onHover: setPointerCursor,
            onClick: (_, elements, chart) => {
                if (!elements.length || !onSelect) return;
                onSelect(chart.data.labels[elements[0].index]);
            },
            plugins: { legend: { display: false } },
            scales: {
                x: CATEGORY_AXIS,
                y: INTEGER_AXIS,
            },
        },
    });
}

function setPointerCursor(event, elements) {
    if (event.native?.target) {
        event.native.target.style.cursor = elements.length ? 'pointer' : 'default';
    }
}

function countByLabels(items, field, labels) {
    const counts = new Map();
    items.forEach((item) => {
        const key = String(item[field]);
        counts.set(key, (counts.get(key) || 0) + 1);
    });
    return labels.map((label) => counts.get(String(label)) || 0);
}

function departmentColors(labels, values, selected) {
    const maxValue = values.length ? Math.max(...values) : 0;
    return labels.map((label, idx) => {
        const base = values[idx] === maxValue && maxValue > 0 ? PALETTE.crimson : PALETTE.navy;
        return !selected || label === selected ? base : dimHex(base, 0.22);
    });
}

function highlightColors(labels, baseColors, selected) {
    return labels.map((label, idx) => {
        const base = baseColors[idx % baseColors.length];
        return !selected || label === selected ? base : dimHex(base, 0.22);
    });
}

function dimHex(hex, alpha) {
    const clean = hex.replace('#', '');
    const r = parseInt(clean.slice(0, 2), 16);
    const g = parseInt(clean.slice(2, 4), 16);
    const b = parseInt(clean.slice(4, 6), 16);
    return `rgba(${r}, ${g}, ${b}, ${alpha})`;
}

function setText(kpi, value) {
    const el = document.querySelector(`[data-kpi="${kpi}"]`);
    if (el) el.textContent = value;
}

function setWidth(kpi, value) {
    const el = document.querySelector(`[data-kpi="${kpi}"]`);
    if (el) el.style.width = value;
}

function formatRupiah(amount) {
    return rupiahFormatter.format(amount);
}
