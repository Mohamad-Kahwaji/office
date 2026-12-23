<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>تقارير العمل الشهرية — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="{{ asset('css/WorkReports.css') }}" rel="stylesheet"/>
</head>
<body>

@php
    $authUser ??= auth('superAdmin')->user()
        ?? auth('admin')->user()
        ?? auth('user')->user();

    $roleLabel ??= match (true) {
        auth('superAdmin')->check() => 'مدير النظام',
        auth('admin')->check()      => 'مشرف',
        default                     => 'مستخدم',
    };

    $userInitials = $authUser?->name
        ? collect(explode(' ', trim($authUser->name)))->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(' ')
        : 'م';

    $openCreateModal = $errors->createReport->any();

    $approvedCount  = $reports->getCollection()->where('status', 'approved')->count();
    $draftCount     = $reports->getCollection()->where('status', 'draft')->count();
    $scheduledCount = $reports->getCollection()->where('generation_type', 'scheduled')->count();
@endphp

<div class="app-shell">
    <div class="sidebar-backdrop hidden" id="sidebar-backdrop" onclick="toggleSidebar()"></div>

    <!-- القائمة الجانبية -->
    <aside class="sidebar" id="app-sidebar">
        <div>
            <div class="sidebar-brand">
                <div class="brand-group">
                    <div class="brand-icon">
                        <span aria-hidden="true" class="material-symbols-outlined">account_balance</span>
                    </div>
                    <div class="brand-text">
                        <span class="brand-title">منصة الثقافة المؤسسية</span>
                        <span class="brand-sub">Institutional Culture Hub</span>
                    </div>
                </div>
                <button aria-label="إغلاق القائمة" class="sidebar-close" onclick="toggleSidebar()" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined">close</span>
                </button>
            </div>

            <div class="sidebar-scope">
                <span>النطاق: إدارة الثقافة المؤسسية</span>
                <span aria-hidden="true" class="material-symbols-outlined">corporate_fare</span>
            </div>

            <nav aria-label="القائمة الرئيسية" class="sidebar-nav">
                <a class="nav-item" href="{{ route('index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined">dashboard</span>
                    <span>لوحة التحكم الرئيسية</span>
                </a>
                <a class="nav-item" href="{{ route('talent.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined">groups</span>
                    <span>بنك الكفاءات</span>
                </a>
                <a class="nav-item" href="{{ route('projects.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined">folder_managed</span>
                    <span>بنك المشاريع والبرامج</span>
                </a>
                <a aria-current="page" class="nav-item active" href="{{ route('reports.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined">assessment</span>
                    <span>تقارير العمل</span>
                </a>
                <a class="nav-item" href="{{ route('attachments.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined">perm_media</span>
                    <span>الاستوديو الإعلامي</span>
                </a>
                <div class="nav-divider"></div>
                <a class="nav-item" href="{{ route('users.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined">manage_accounts</span>
                    <span>إدارة المستخدمين</span>
                </a>
            </nav>
        </div>

        <div class="sidebar-footer">
            <span class="mono">v2.4 • Enterprise</span>
            <span>بنية موحدة</span>
        </div>
    </aside>

    <!-- العمود الرئيسي -->
    <div class="main-column">
        <!-- الشريط العلوي -->
        <header class="topbar">
            <div class="topbar-start">
                <button aria-label="فتح القائمة الجانبية" class="menu-btn" onclick="toggleSidebar()" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined">menu</span>
                </button>
                <div class="search-box">
                    <span aria-hidden="true" class="material-symbols-outlined">search</span>
                    <input id="report-search" oninput="filterReports()" class="search-input" placeholder="ابحث بالفترة أو اسم الدائرة أو المعد..." type="search"/>
                </div>
            </div>

            <div class="topbar-end">
                <div class="user-cluster">
                    <div class="user-avatar">{{ $userInitials }}</div>
                    <a href="{{ route('profile.edit') }}" class="profile-link" title="عرض وتعديل الملف الشخصي">
                        <div class="profile-text">
                            <span class="profile-name">{{ $authUser?->name ?? 'المستخدم' }}</span>
                            <span class="profile-role">{{ $roleLabel }}</span>
                        </div>
                        <span aria-hidden="true" class="material-symbols-outlined">person</span>
                    </a>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn" title="تسجيل الخروج">
                        <span aria-hidden="true" class="material-symbols-outlined">logout</span>
                        <span class="hide-mobile">تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- محتوى الصفحة -->
        <main class="page-content">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    <span aria-hidden="true" class="material-symbols-outlined">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    <span aria-hidden="true" class="material-symbols-outlined">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- ترويسة الصفحة -->
            <section class="page-header">
                <div>
                    <h1 class="page-title">تقارير العمل الشهرية</h1>
                    <p class="page-subtitle">إنشاء ومراجعة تقارير دوائر تنمية الثقافة المؤسسية مع التلخيص بالذكاء الاصطناعي وتصدير قالب Excel الرسمي.</p>
                </div>
                <div class="header-actions">
                    <button type="button" class="btn btn-primary" onclick="openCreateModal()">
                        <span aria-hidden="true" class="material-symbols-outlined">add</span>
                        <span>إنشاء تقرير شهري جديد</span>
                    </button>
                </div>
            </section>

            <!-- بطاقات الإحصائيات -->
            <section class="kpi-grid">
                <article class="kpi-card">
                    <span class="kpi-label">إجمالي التقارير</span>
                    <span class="kpi-value kpi-primary">{{ $reports->total() }}</span>
                </article>
                <article class="kpi-card">
                    <span class="kpi-label">تقارير معتمدة</span>
                    <span class="kpi-value kpi-success">{{ $approvedCount }}</span>
                </article>
                <article class="kpi-card">
                    <span class="kpi-label">مسودات قيد المراجعة</span>
                    <span class="kpi-value kpi-warning">{{ $draftCount }}</span>
                </article>
                <article class="kpi-card">
                    <span class="kpi-label">مجدولة تلقائياً</span>
                    <span class="kpi-value kpi-secondary">{{ $scheduledCount }}</span>
                </article>
            </section>

            <!-- شريط الفلترة -->
            <section class="panel">
                <div class="panel-header">
                    <div class="toolbar">
                        <span class="panel-title">
                            <span aria-hidden="true" class="material-symbols-outlined">description</span>
                            <span>سجل التقارير الشهرية</span>
                        </span>
                        <div class="toolbar-filters">
                            <select id="filter-status" onchange="filterReports()" class="form-select" style="width: auto;">
                                <option value="">كل الحالات</option>
                                <option value="draft">مسودة</option>
                                <option value="approved">معتمد</option>
                            </select>
                            <select id="filter-type" onchange="filterReports()" class="form-select" style="width: auto;">
                                <option value="">كل طرق الإنشاء</option>
                                <option value="manual">يدوي</option>
                                <option value="scheduled">مجدول تلقائياً</option>
                            </select>
                        </div>
                    </div>
                </div>
            </section>

            <!-- شبكة بطاقات التقارير -->
            <section class="reports-grid" id="reports-grid">
                @forelse ($reports as $report)
                    <article class="report-card"
                             data-status="{{ $report->status }}"
                             data-type="{{ $report->generation_type }}">
                        <div>
                            <div class="report-card-top">
                                <div>
                                    <h2 class="report-card-title">{{ $report->department_name }}</h2>
                                    <div class="report-card-period">الفترة: {{ $report->report_period }}</div>
                                </div>
                                <div class="report-card-badges">
                                    @if ($report->status === 'approved')
                                        <span class="badge badge-approved">معتمد</span>
                                    @else
                                        <span class="badge badge-draft">مسودة</span>
                                    @endif

                                    @if ($report->generation_type === 'scheduled')
                                        <span class="badge badge-scheduled">
                                            <span aria-hidden="true" class="material-symbols-outlined">schedule</span>
                                            <span>مجدول</span>
                                        </span>
                                    @else
                                        <span class="badge badge-manual">يدوي</span>
                                    @endif
                                </div>
                            </div>

                            <div class="report-card-meta" style="margin-top: 10px;">
                                <span><strong>معد التقرير:</strong> {{ $report->prepared_by ?: '—' }}</span>
                                <span><strong>الجهة المقدم إليها:</strong> {{ $report->submitted_to ?: '—' }}</span>
                            </div>

                            <p class="report-card-summary" style="margin-top: 10px;">
                                {{ $report->overall_progress ?: 'لم تتم كتابة حالة التقدم العام بعد — افتح التقرير للتعبئة أو التوليد عبر الذكاء الاصطناعي.' }}
                            </p>

                            <div class="report-stats-row" style="margin-top: 12px;">
                                <span class="stat-chip">الفعاليات والاجتماعات: {{ $report->events_count }}</span>
                                <span class="stat-chip">التحديات: {{ $report->challenges_count }}</span>
                                <span class="stat-chip">الأولويات: {{ $report->priorities_count }}</span>
                            </div>
                        </div>

                        <div class="report-card-footer">
                            <a href="{{ route('reports.show', $report->id) }}" class="btn btn-primary btn-sm">
                                <span aria-hidden="true" class="material-symbols-outlined">open_in_new</span>
                                <span>فتح وتعبئة التقرير</span>
                            </a>

                            <div class="actions-group">
                                @if (Route::has('reports.exportExcel'))
                                    <a href="{{ route('reports.exportExcel', $report->id) }}" class="btn btn-success btn-sm" title="تصدير ملف Excel">
                                        <span aria-hidden="true" class="material-symbols-outlined">download</span>
                                        <span>Excel</span>
                                    </a>
                                @endif

                                <form action="{{ route('reports.destroy', $report->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('هل أنت متأكد من حذف هذا التقرير وكل محتوياته نهائياً؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="حذف التقرير">
                                        <span aria-hidden="true" class="material-symbols-outlined">delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="empty-card">
                        لا توجد تقارير عمل مضافة بعد. اضغط على <strong>«إنشاء تقرير شهري جديد»</strong> للبدء.
                    </div>
                @endforelse
            </section>

            <div id="empty-filter-msg" class="empty-card hidden">
                لا توجد تقارير مطابقة للبحث أو التصفية المحددة.
            </div>

            @if ($reports->hasPages())
                <div class="pagination-wrap">
                    {{ $reports->links() }}
                </div>
            @endif
        </main>
    </div>
</div>

<!-- مودال إنشاء تقرير شهري جديد -->
<div class="modal-overlay {{ $openCreateModal ? '' : 'hidden' }}"
     id="create-report-modal"
     onclick="if (event.target.id === 'create-report-modal') closeCreateModal()">
    <div class="modal-box">
        <div class="modal-header">
            <h2 class="modal-title">إنشاء مسودة تقرير شهري جديد</h2>
            <button type="button" onclick="closeCreateModal()" aria-label="إغلاق">
                <span aria-hidden="true" class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form action="{{ route('reports.store') }}" method="POST" class="modal-body">
            @csrf
            <div class="form-grid">
                <label class="form-field full">
                    <span class="form-label">اسم الدائرة *</span>
                    <input name="department_name"
                           type="text"
                           class="form-input"
                           value="{{ old('department_name', 'دائرة التنمية الثقافية - حمص') }}"
                           required/>
                    @error('department_name', 'createReport') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="form-field">
                    <span class="form-label">الفترة الزمنية المشمولة (الشهر) *</span>
                    <input name="report_period"
                           type="month"
                           class="form-input"
                           value="{{ old('report_period', now()->format('Y-m')) }}"
                           required/>
                    @error('report_period', 'createReport') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="form-field">
                    <span class="form-label">معد التقرير</span>
                    <input name="prepared_by"
                           type="text"
                           class="form-input"
                           value="{{ old('prepared_by', $authUser?->name) }}"
                           placeholder="يُعبأ تلقائياً باسمك إن تُرك فارغاً"/>
                </label>

                <label class="form-field">
                    <span class="form-label">الجهة المقدم إليها التقرير</span>
                    <input name="submitted_to"
                           type="text"
                           class="form-input"
                           value="{{ old('submitted_to') }}"
                           placeholder="مثال: مديرية التنمية / الإدارة العليا"/>
                </label>

                <label class="form-field">
                    <span class="form-label">اسم مدير الدائرة (للتوقيع)</span>
                    <input name="director_name"
                           type="text"
                           class="form-input"
                           value="{{ old('director_name') }}"
                           placeholder="يظهر في خانة التوقيع أسفل التقرير"/>
                </label>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeCreateModal()">إلغاء</button>
                <button type="submit" class="btn btn-primary">إنشاء وفتح التقرير</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('app-sidebar')?.classList.toggle('open');
        document.getElementById('sidebar-backdrop')?.classList.toggle('hidden');
    }

    function openCreateModal() {
        document.getElementById('create-report-modal')?.classList.remove('hidden');
    }

    function closeCreateModal() {
        document.getElementById('create-report-modal')?.classList.add('hidden');
    }

    function filterReports() {
        const query  = (document.getElementById('report-search')?.value || '').trim().toLowerCase();
        const status = document.getElementById('filter-status')?.value || '';
        const type   = document.getElementById('filter-type')?.value || '';
        const cards  = Array.from(document.querySelectorAll('.report-card'));
        let visible  = 0;

        cards.forEach((card) => {
            const matchText   = !query || card.textContent.toLowerCase().includes(query);
            const matchStatus = !status || card.dataset.status === status;
            const matchType   = !type || card.dataset.type === type;
            const show = matchText && matchStatus && matchType;
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        const emptyMsg = document.getElementById('empty-filter-msg');
        if (emptyMsg && cards.length > 0) {
            emptyMsg.classList.toggle('hidden', visible > 0);
        }
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeCreateModal();
    });
</script>
</body>
</html>
