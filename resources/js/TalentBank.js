const STATUS_CONFIG = {
    new: { label: 'جديد', badge: 'status-badge-new' },
    under_review: { label: 'قيد الدراسة', badge: 'status-badge-under_review' },
    accept: { label: 'مقبول', badge: 'status-badge-accept' },
    reject: { label: 'مرفوض', badge: 'status-badge-reject' },
};

const ALL_STATUS_BADGES = Object.values(STATUS_CONFIG).map((s) => s.badge);

function toggleSidebar() {
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    if (!sidebar || !backdrop) return;

    sidebar.classList.toggle('translate-x-full');
    backdrop.classList.toggle('hidden');
}

function toggleStatusMenu(triggerBtn) {
    const dropdown = triggerBtn.closest('.status-dropdown');
    const menu = dropdown.querySelector('.status-menu');
    const isHidden = menu.classList.contains('hidden');

    document.querySelectorAll('.status-menu').forEach((m) => m.classList.add('hidden'));

    if (isHidden) {
        menu.classList.remove('hidden');
    }
}

async function changeTalentStatus(optionBtn, newStatus) {
    const dropdown = optionBtn.closest('.status-dropdown');
    const card = dropdown.closest('.talent-card');
    const trigger = dropdown.querySelector('.status-trigger');
    const labelEl = dropdown.querySelector('.status-label');
    const menu = dropdown.querySelector('.status-menu');

    menu.classList.add('hidden');

    if (dropdown.dataset.current === newStatus) return;

    const url = dropdown.dataset.url;
    const csrfToken = document.querySelector('meta[name="csrf-token"]') ? .content;

    trigger.style.opacity = '0.5';
    trigger.style.pointerEvents = 'none';

    try {
        const response = await fetch(url, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ status: newStatus }),
        });

        if (!response.ok) {
            throw new Error('Failed to update status');
        }

        const config = STATUS_CONFIG[newStatus];

        // تحديث لون ونص الزر
        trigger.classList.remove(...ALL_STATUS_BADGES);
        trigger.classList.add(config.badge);
        labelEl.textContent = config.label;

        // تحديث علامة الصح داخل القائمة
        dropdown.querySelectorAll('.status-check').forEach((icon) => icon.classList.add('hidden'));
        optionBtn.querySelector('.status-check').classList.remove('hidden');

        // تحديث الحالة المخزنة للفلترة وتحديث العدادات
        dropdown.dataset.current = newStatus;
        card.dataset.status = newStatus;

        updateKpiCounters();
        filterTalents();
    } catch (error) {
        alert('تعذّر تحديث الحالة، يرجى المحاولة مرة أخرى.');
        console.error(error);
    } finally {
        trigger.style.opacity = '';
        trigger.style.pointerEvents = '';
    }
}

function updateKpiCounters() {
    const cards = Array.from(document.querySelectorAll('.talent-card'));
    const counts = {
        total: cards.length,
        new: 0,
        under_review: 0,
        accept: 0,
    };

    cards.forEach((card) => {
        const st = card.dataset.status;
        if (st in counts) counts[st]++;
    });

    const totalEl = document.getElementById('kpi-total');
    const newEl = document.getElementById('kpi-new');
    const reviewEl = document.getElementById('kpi-under_review');
    const acceptEl = document.getElementById('kpi-accept');

    if (totalEl) totalEl.textContent = counts.total;
    if (newEl) newEl.textContent = counts.new;
    if (reviewEl) reviewEl.textContent = counts.under_review;
    if (acceptEl) acceptEl.textContent = counts.accept;
}

function filterTalents() {
    const searchVal = (document.getElementById('talent-search') ? .value || '').trim().toLowerCase();
    const statusVal = document.getElementById('status-filter') ? .value || '';
    const dirVal = document.getElementById('directorate-filter') ? .value || '';

    const cards = Array.from(document.querySelectorAll('.talent-card'));
    let visibleCount = 0;

    cards.forEach((card) => {
        const text = card.textContent.toLowerCase();
        const matchesSearch = !searchVal || text.includes(searchVal);
        const matchesStatus = !statusVal || card.dataset.status === statusVal;
        const matchesDir = !dirVal || card.dataset.dir === dirVal;

        const show = matchesSearch && matchesStatus && matchesDir;
        card.style.display = show ? '' : 'none';
        if (show) visibleCount++;
    });

    const emptyEl = document.getElementById('talent-empty');
    if (emptyEl) {
        emptyEl.classList.toggle('hidden', visibleCount > 0);
    }

    const countEl = document.getElementById('talent-count-label');
    if (countEl) {
        countEl.textContent = `عرض ${visibleCount} من أصل ${cards.length} مرشحاً`;
    }
}

// إغلاق القائمة عند الضغط خارجها
document.addEventListener('click', (event) => {
    if (!event.target.closest('.status-dropdown')) {
        document.querySelectorAll('.status-menu').forEach((m) => m.classList.add('hidden'));
    }
});
