<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>تقرير {{ $report->report_period }} — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />
    <link href="{{ asset('css/WorkReports.css') }}" rel="stylesheet" />
</head>

<body>

    @php
    $authUser ??= auth('superAdmin')->user()
    ?? auth('admin')->user()
    ?? auth('user')->user();

    $roleLabel ??= match (true) {
    auth('superAdmin')->check() => 'مدير النظام',
    auth('admin')->check() => 'مشرف',
    default => 'مستخدم',
    };

    $userInitials = $authUser?->name
    ? collect(explode(' ', trim($authUser->name)))->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(' ')
    : 'م';

    $activeSection = session('active_section', 'activities');

    $impactLabels = [
    'high' => ['text' => 'مرتفع', 'class' => 'badge-high'],
    'medium' => ['text' => 'متوسط', 'class' => 'badge-medium'],
    'low' => ['text' => 'منخفض', 'class' => 'badge-low'],
    ];

    $priorityLabels = [
    'urgent' => ['text' => 'عاجل', 'class' => 'badge-urgent'],
    'important' => ['text' => 'هام', 'class' => 'badge-important'],
    'medium' => ['text' => 'متوسط', 'class' => 'badge-low'],
    ];

    $totalAttendees = (int) $activities->sum('attendees_count') + (int) $meetings->sum('attendees_count');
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
                    <a href="{{ route('reports.index') }}" class="btn btn-outline btn-sm">
                        <span aria-hidden="true" class="material-symbols-outlined">arrow_forward</span>
                        <span>العودة لسجل التقارير</span>
                    </a>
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

                @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <span aria-hidden="true" class="material-symbols-outlined">error</span>
                    <ul class="alert-list">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- ترويسة التقرير وأزرار الإجراءات -->
                <section class="page-header">
                    <div>
                        <div class="breadcrumb no-print">
                            <a href="{{ route('reports.index') }}">تقارير العمل</a>
                            <span> / </span>
                            <span>تقرير {{ $report->report_period }}</span>
                        </div>
                        <div class="title-row">
                            <h1 class="page-title">التقرير الشهري — {{ $report->report_period }}</h1>
                            @if ($report->status === 'approved')
                            <span class="badge badge-approved">معتمد</span>
                            @else
                            <span class="badge badge-draft">مسودة</span>
                            @endif
                            @if ($report->generation_type === 'scheduled')
                            <span class="badge badge-scheduled">مجدول تلقائياً</span>
                            @else
                            <span class="badge badge-manual">يدوي</span>
                            @endif
                        </div>
                        <p class="page-subtitle">{{ $report->department_name }}</p>
                    </div>

                    <div class="header-actions no-print">
                        <form action="{{ route('reports.toggleStatus', $report->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn {{ $report->status === 'approved' ? 'btn-warning' : 'btn-secondary' }}">
                                <span aria-hidden="true" class="material-symbols-outlined">
                                    {{ $report->status === 'approved' ? 'edit_note' : 'verified' }}
                                </span>
                                <span>{{ $report->status === 'approved' ? 'إعادة إلى مسودة' : 'اعتماد التقرير' }}</span>
                            </button>
                        </form>

                        @if (Route::has('reports.exportExcel'))
                        <a href="{{ route('reports.exportExcel', $report->id) }}" class="btn btn-success">
                            <span aria-hidden="true" class="material-symbols-outlined">download</span>
                            <span>تصدير Excel</span>
                        </a>
                        @endif

                        <button type="button" class="btn btn-outline" onclick="window.print()">
                            <span aria-hidden="true" class="material-symbols-outlined">print</span>
                            <span>طباعة</span>
                        </button>
                    </div>
                </section>

                <!-- إحصائيات سريعة للتقرير -->
                <section class="kpi-grid">
                    <article class="kpi-card">
                        <span class="kpi-label">الأنشطة والفعاليات</span>
                        <span class="kpi-value kpi-primary">{{ $activities->count() }}</span>
                    </article>
                    <article class="kpi-card">
                        <span class="kpi-label">الاجتماعات وورش العمل</span>
                        <span class="kpi-value kpi-secondary">{{ $meetings->count() }}</span>
                    </article>
                    <article class="kpi-card">
                        <span class="kpi-label">إجمالي الحضور</span>
                        <span class="kpi-value kpi-success">{{ $totalAttendees }}</span>
                    </article>
                    <article class="kpi-card">
                        <span class="kpi-label">التحديات / الأولويات</span>
                        <span class="kpi-value kpi-warning">{{ $report->challenges->count() }} / {{ $report->priorities->count() }}</span>
                    </article>
                </section>

                <!-- بيانات الترويسة + حالة التقدم العام (AI) -->
                <section class="panel">
                    <div class="panel-header">
                        <h2 class="panel-title">
                            <span aria-hidden="true" class="material-symbols-outlined">info</span>
                            <span>البيانات الأساسية وحالة التقدم العام</span>
                        </h2>

                        @if (Route::has('reports.aiSummary'))
                        <form action="{{ route('reports.aiSummary', $report->id) }}"
                            method="POST"
                            class="no-print"
                            onsubmit="const btn = this.querySelector('button'); btn.disabled = true; btn.querySelector('.btn-label').textContent = 'جاري التوليد بالـ AI...';">
                            @csrf
                            <button type="submit" class="btn btn-ai btn-sm">
                                <span aria-hidden="true" class="material-symbols-outlined">auto_awesome</span>
                                <span class="btn-label">توليد حالة التقدم العام بالـ AI</span>
                            </button>
                        </form>
                        @endif
                    </div>

                    <form action="{{ route('reports.update', $report->id) }}" method="POST" class="panel-body">
                        @csrf
                        @method('PUT')

                        <div class="form-grid">
                            <label class="form-field">
                                <span class="form-label">اسم الدائرة *</span>
                                <input name="department_name" type="text" class="form-input" value="{{ old('department_name', $report->department_name) }}" required />
                            </label>

                            <label class="form-field">
                                <span class="form-label">الفترة الزمنية المشمولة *</span>
                                <input name="report_period" type="text" class="form-input" value="{{ old('report_period', $report->report_period) }}" required />
                            </label>

                            <label class="form-field">
                                <span class="form-label">معد التقرير</span>
                                <input name="prepared_by" type="text" class="form-input" value="{{ old('prepared_by', $report->prepared_by) }}" />
                            </label>

                            <label class="form-field">
                                <span class="form-label">الجهة المقدم إليها التقرير</span>
                                <input name="submitted_to" type="text" class="form-input" value="{{ old('submitted_to', $report->submitted_to) }}" />
                            </label>

                            <label class="form-field full">
                                <span class="form-label">اسم مدير دائرة تنمية الثقافة المؤسسية (للتوقيع)</span>
                                <input name="director_name" type="text" class="form-input" value="{{ old('director_name', $report->director_name) }}" />
                            </label>

                            <div class="form-field full ai-box">
                                <div class="ai-box-header">
                                    <label for="overall_progress" class="form-label" style="color: var(--color-ai);">
                                        حالة التقدم العام للشهر (يمكن توليدها بالـ AI ثم تعديلها يدوياً)
                                    </label>
                                </div>
                                <textarea id="overall_progress"
                                    name="overall_progress"
                                    rows="4"
                                    class="form-textarea"
                                    placeholder="اكتب ملخص التقدم العام للشهر أو اضغط على زر التوليد بالـ AI بالأعلى بعد إضافة الأنشطة والتحديات...">{{ old('overall_progress', $report->overall_progress) }}</textarea>
                            </div>
                        </div>

                        <div class="modal-footer no-print">
                            <button type="submit" class="btn btn-primary">
                                <span aria-hidden="true" class="material-symbols-outlined">save</span>
                                <span>حفظ بيانات الترويسة</span>
                            </button>
                        </div>
                    </form>
                </section>

                <!-- شريط تبويبات الأقسام الأربعة -->
                <div class="tabs-bar no-print" role="tablist">
                    <button type="button"
                        class="tab-btn {{ $activeSection === 'activities' ? 'active' : '' }}"
                        onclick="switchSection('activities', this)">
                        1. الأنشطة والفعاليات ({{ $activities->count() }})
                    </button>
                    <button type="button"
                        class="tab-btn {{ $activeSection === 'meetings' ? 'active' : '' }}"
                        onclick="switchSection('meetings', this)">
                        2. الاجتماعات وورش العمل ({{ $meetings->count() }})
                    </button>
                    <button type="button"
                        class="tab-btn {{ $activeSection === 'challenges' ? 'active' : '' }}"
                        onclick="switchSection('challenges', this)">
                        3. التحديات والمعوقات ({{ $report->challenges->count() }})
                    </button>
                    <button type="button"
                        class="tab-btn {{ $activeSection === 'priorities' ? 'active' : '' }}"
                        onclick="switchSection('priorities', this)">
                        4. أولويات الشهر التالي ({{ $report->priorities->count() }})
                    </button>
                </div>

                <!-- ================================================= -->
                <!-- القسم 1: الأنشطة والفعاليات                        -->
                <!-- ================================================= -->
                <section id="section-activities" class="tab-panel panel {{ $activeSection === 'activities' ? '' : 'hidden' }}">
                    <div class="panel-header">
                        <h2 class="panel-title">
                            <span aria-hidden="true" class="material-symbols-outlined">event</span>
                            <span>1. الأنشطة والفعاليات</span>
                        </h2>
                        <button type="button" class="btn btn-primary btn-sm no-print" onclick="openEventModal('activity')">
                            <span aria-hidden="true" class="material-symbols-outlined">add</span>
                            <span>إضافة نشاط / فعالية</span>
                        </button>
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>النشاط / الفعالية</th>
                                    <th>تاريخها</th>
                                    <th>الفئة المستهدفة</th>
                                    <th>المخرج المتوقع</th>
                                    <th>مكان إقامتها</th>
                                    <th>عدد الحضور</th>
                                    <th>الملاحظات</th>
                                    <th class="no-print">حذف</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($activities as $index => $item)
                                <tr>
                                    <td class="mono">{{ $index + 1 }}</td>
                                    <td><strong>{{ $item->title }}</strong></td>
                                    <td class="mono">{{ $item->event_date?->format('Y-m-d') ?? '—' }}</td>
                                    <td>{{ $item->target_audience ?: '—' }}</td>
                                    <td>{{ $item->expected_output ?: '—' }}</td>
                                    <td>{{ $item->location ?: '—' }}</td>
                                    <td class="mono">{{ $item->attendees_count ?? '—' }}</td>
                                    <td>{{ $item->notes ?: '—' }}</td>
                                    <td class="no-print">
                                        <form action="{{ route('reports.events.destroy', $item->id) }}" method="POST" onsubmit="return confirm('حذف هذا النشاط؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="حذف">
                                                <span aria-hidden="true" class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="empty-cell">لا توجد أنشطة أو فعاليات مسجلة في هذا التقرير بعد.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- ================================================= -->
                <!-- القسم 2: الاجتماعات وورش العمل                     -->
                <!-- ================================================= -->
                <section id="section-meetings" class="tab-panel panel {{ $activeSection === 'meetings' ? '' : 'hidden' }}">
                    <div class="panel-header">
                        <h2 class="panel-title">
                            <span aria-hidden="true" class="material-symbols-outlined">groups_3</span>
                            <span>2. الاجتماعات وورش العمل</span>
                        </h2>
                        <button type="button" class="btn btn-primary btn-sm no-print" onclick="openEventModal('meeting')">
                            <span aria-hidden="true" class="material-symbols-outlined">add</span>
                            <span>إضافة اجتماع / ورشة</span>
                        </button>
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>الاجتماع وورشة العمل</th>
                                    <th>تاريخه</th>
                                    <th>الفئة المستهدفة</th>
                                    <th>المخرج المتوقع</th>
                                    <th>مكان إقامتها</th>
                                    <th>عدد الحضور</th>
                                    <th>الملاحظات</th>
                                    <th class="no-print">حذف</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($meetings as $index => $item)
                                <tr>
                                    <td class="mono">{{ $index + 1 }}</td>
                                    <td><strong>{{ $item->title }}</strong></td>
                                    <td class="mono">{{ $item->event_date?->format('Y-m-d') ?? '—' }}</td>
                                    <td>{{ $item->target_audience ?: '—' }}</td>
                                    <td>{{ $item->expected_output ?: '—' }}</td>
                                    <td>{{ $item->location ?: '—' }}</td>
                                    <td class="mono">{{ $item->attendees_count ?? '—' }}</td>
                                    <td>{{ $item->notes ?: '—' }}</td>
                                    <td class="no-print">
                                        <form action="{{ route('reports.events.destroy', $item->id) }}" method="POST" onsubmit="return confirm('حذف هذا الاجتماع؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="حذف">
                                                <span aria-hidden="true" class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="empty-cell">لا توجد اجتماعات أو ورش عمل مسجلة في هذا التقرير بعد.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- ================================================= -->
                <!-- القسم 3: التحديات والمعوقات                        -->
                <!-- ================================================= -->
                <section id="section-challenges" class="tab-panel panel {{ $activeSection === 'challenges' ? '' : 'hidden' }}">
                    <div class="panel-header">
                        <h2 class="panel-title">
                            <span aria-hidden="true" class="material-symbols-outlined">warning</span>
                            <span>3. التحديات والمعوقات</span>
                        </h2>
                        <button type="button" class="btn btn-primary btn-sm no-print" onclick="openModal('challenge-modal')">
                            <span aria-hidden="true" class="material-symbols-outlined">add</span>
                            <span>إضافة تحدّي / معوق</span>
                        </button>
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>التحدي / المعوق</th>
                                    <th>تصنيفه</th>
                                    <th>درجة التأثير</th>
                                    <th>أسباب الظهور</th>
                                    <th>الأثر المتوقع</th>
                                    <th>جهة المعالجة</th>
                                    <th>الوضع الحالي</th>
                                    <th>اقتراحات المعالجة</th>
                                    <th class="no-print">حذف</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($report->challenges as $index => $item)
                                @php $impact = $impactLabels[$item->impact_level] ?? $impactLabels['medium']; @endphp
                                <tr>
                                    <td class="mono">{{ $index + 1 }}</td>
                                    <td><strong>{{ $item->challenge }}</strong></td>
                                    <td>{{ $item->category ?: '—' }}</td>
                                    <td><span class="badge {{ $impact['class'] }}">{{ $impact['text'] }}</span></td>
                                    <td>{{ $item->causes ?: '—' }}</td>
                                    <td>{{ $item->expected_impact ?: '—' }}</td>
                                    <td>{{ $item->responsible_entity ?: '—' }}</td>
                                    <td>{{ $item->current_status ?: '—' }}</td>
                                    <td>{{ $item->proposed_solutions ?: '—' }}</td>
                                    <td class="no-print">
                                        <form action="{{ route('reports.challenges.destroy', $item->id) }}" method="POST" onsubmit="return confirm('حذف هذا التحدي؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="حذف">
                                                <span aria-hidden="true" class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="empty-cell">لا توجد تحديات أو معوقات مسجلة في هذا التقرير بعد.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- ================================================= -->
                <!-- القسم 4: أولويات الشهر التالي                      -->
                <!-- ================================================= -->
                <section id="section-priorities" class="tab-panel panel {{ $activeSection === 'priorities' ? '' : 'hidden' }}">
                    <div class="panel-header">
                        <h2 class="panel-title">
                            <span aria-hidden="true" class="material-symbols-outlined">flag</span>
                            <span>4. أولويات الشهر التالي</span>
                        </h2>
                        <button type="button" class="btn btn-primary btn-sm no-print" onclick="openModal('priority-modal')">
                            <span aria-hidden="true" class="material-symbols-outlined">add</span>
                            <span>إضافة أولوية / مهمة</span>
                        </button>
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>المهمة</th>
                                    <th>تصنيفها</th>
                                    <th>تاريخ البدء</th>
                                    <th>تاريخ الانتهاء</th>
                                    <th>مسؤول التنفيذ</th>
                                    <th>المخرج المتوقع</th>
                                    <th>نسبة الإنجاز</th>
                                    <th>جهات مساندة</th>
                                    <th class="no-print">حذف</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($report->priorities as $index => $item)
                                @php $prio = $priorityLabels[$item->priority] ?? $priorityLabels['important']; @endphp
                                <tr>
                                    <td class="mono">{{ $index + 1 }}</td>
                                    <td><strong>{{ $item->title }}</strong></td>
                                    <td><span class="badge {{ $prio['class'] }}">{{ $prio['text'] }}</span></td>
                                    <td class="mono">{{ $item->start_date?->format('Y-m-d') ?? '—' }}</td>
                                    <td class="mono">{{ $item->end_date?->format('Y-m-d') ?? '—' }}</td>
                                    <td>{{ $item->assignee ?: '—' }}</td>
                                    <td>{{ $item->expected_output ?: '—' }}</td>
                                    <td>
                                        <div class="progress-inline">
                                            <div class="progress-track">
                                                <div class="progress-fill" style="width: {{ (int) $item->progress }}%;"></div>
                                            </div>
                                            <span class="mono">{{ (int) $item->progress }}%</span>
                                        </div>
                                    </td>
                                    <td>{{ $item->supporting_entities ?: '—' }}</td>
                                    <td class="no-print">
                                        <form action="{{ route('reports.priorities.destroy', $item->id) }}" method="POST" onsubmit="return confirm('حذف هذه الأولوية؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="حذف">
                                                <span aria-hidden="true" class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="empty-cell">لا توجد أولويات مسجلة للشهر التالي بعد.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- خانة التوقيعات (تظهر عند الطباعة فقط) -->
                <section class="print-only">
                    <div class="signatures-grid">
                        <div class="signature-box">
                            <div>اسم وتوقيع معد التقرير</div>
                            <div class="signature-line">{{ $report->prepared_by ?: '........................................' }}</div>
                        </div>
                        <div class="signature-box">
                            <div>اسم وتوقيع مدير دائرة تنمية الثقافة المؤسسية</div>
                            <div class="signature-line">{{ $report->director_name ?: '........................................' }}</div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <!-- ================================================= -->
    <!-- Modal 1: إضافة نشاط/فعالية أو اجتماع/ورشة          -->
    <!-- ================================================= -->
    <div class="modal-overlay hidden" id="event-modal" onclick="if (event.target.id === 'event-modal') closeModal('event-modal')">
        <div class="modal-box">
            <div class="modal-header">
                <h2 class="modal-title" id="event-modal-title">إضافة نشاط / فعالية</h2>
                <button type="button" onclick="closeModal('event-modal')" aria-label="إغلاق">
                    <span aria-hidden="true" class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form action="{{ route('reports.events.store', $report->id) }}" method="POST" class="modal-body">
                @csrf
                <input type="hidden" name="type" id="event-type-input" value="activity" />

                <div class="form-grid">
                    <label class="form-field full">
                        <span class="form-label" id="event-title-label">اسم النشاط / الفعالية *</span>
                        <input name="title" type="text" class="form-input" required />
                    </label>

                    <label class="form-field">
                        <span class="form-label">التاريخ</span>
                        <input name="event_date" type="date" class="form-input" />
                    </label>

                    <label class="form-field">
                        <span class="form-label">عدد الحضور</span>
                        <input name="attendees_count" type="number" min="0" class="form-input" />
                    </label>

                    <label class="form-field">
                        <span class="form-label">الفئة المستهدفة</span>
                        <input name="target_audience" type="text" class="form-input" />
                    </label>

                    <label class="form-field">
                        <span class="form-label">مكان الإقامة</span>
                        <input name="location" type="text" class="form-input" />
                    </label>

                    <label class="form-field full">
                        <span class="form-label">المخرج المتوقع</span>
                        <input name="expected_output" type="text" class="form-input" />
                    </label>

                    <label class="form-field full">
                        <span class="form-label">الملاحظات</span>
                        <textarea name="notes" rows="2" class="form-textarea"></textarea>
                    </label>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('event-modal')">إلغاء</button>
                    <button type="submit" class="btn btn-primary">إضافة للتقرير</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================================================= -->
    <!-- Modal 2: إضافة تحدّي / معوق                       -->
    <!-- ================================================= -->
    <div class="modal-overlay hidden" id="challenge-modal" onclick="if (event.target.id === 'challenge-modal') closeModal('challenge-modal')">
        <div class="modal-box">
            <div class="modal-header">
                <h2 class="modal-title">إضافة تحدّي / معوق</h2>
                <button type="button" onclick="closeModal('challenge-modal')" aria-label="إغلاق">
                    <span aria-hidden="true" class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form action="{{ route('reports.challenges.store', $report->id) }}" method="POST" class="modal-body">
                @csrf
                <div class="form-grid">
                    <label class="form-field full">
                        <span class="form-label">التحدي / المعوق *</span>
                        <input name="challenge" type="text" class="form-input" required />
                    </label>

                    <label class="form-field">
                        <span class="form-label">تصنيفه</span>
                        <input name="category" type="text" class="form-input" placeholder="إداري، تقني، لوجستي، مالي..." />
                    </label>

                    <label class="form-field">
                        <span class="form-label">درجة تأثيره *</span>
                        <select name="impact_level" class="form-select" required>
                            <option value="high">مرتفع</option>
                            <option value="medium" selected>متوسط</option>
                            <option value="low">منخفض</option>
                        </select>
                    </label>

                    <label class="form-field">
                        <span class="form-label">جهة المعالجة</span>
                        <input name="responsible_entity" type="text" class="form-input" />
                    </label>

                    <label class="form-field">
                        <span class="form-label">الوضع الحالي</span>
                        <input name="current_status" type="text" class="form-input" placeholder="قيد المتابعة، معلّق، تم رفعه..." />
                    </label>

                    <label class="form-field full">
                        <span class="form-label">أسباب ظهور التحدي</span>
                        <textarea name="causes" rows="2" class="form-textarea"></textarea>
                    </label>

                    <label class="form-field full">
                        <span class="form-label">الأثر المتوقع في حال عدم المعالجة</span>
                        <textarea name="expected_impact" rows="2" class="form-textarea"></textarea>
                    </label>

                    <label class="form-field full">
                        <span class="form-label">اقتراحات المعالجة</span>
                        <textarea name="proposed_solutions" rows="2" class="form-textarea"></textarea>
                    </label>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('challenge-modal')">إلغاء</button>
                    <button type="submit" class="btn btn-primary">إضافة التحدي</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================================================= -->
    <!-- Modal 3: إضافة أولوية للشهر التالي                 -->
    <!-- ================================================= -->
    <div class="modal-overlay hidden" id="priority-modal" onclick="if (event.target.id === 'priority-modal') closeModal('priority-modal')">
        <div class="modal-box">
            <div class="modal-header">
                <h2 class="modal-title">إضافة أولوية للشهر التالي</h2>
                <button type="button" onclick="closeModal('priority-modal')" aria-label="إغلاق">
                    <span aria-hidden="true" class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form action="{{ route('reports.priorities.store', $report->id) }}" method="POST" class="modal-body">
                @csrf
                <div class="form-grid">
                    <label class="form-field full">
                        <span class="form-label">المهمة *</span>
                        <input name="title" type="text" class="form-input" required />
                    </label>

                    <label class="form-field">
                        <span class="form-label">تصنيفها *</span>
                        <select name="priority" class="form-select" required>
                            <option value="urgent">عاجل</option>
                            <option value="important" selected>هام</option>
                            <option value="medium">متوسط</option>
                        </select>
                    </label>

                    <label class="form-field">
                        <span class="form-label">نسبة الإنجاز (%)</span>
                        <input name="progress" type="number" min="0" max="100" value="0" class="form-input" />
                    </label>

                    <label class="form-field">
                        <span class="form-label">تاريخ البدء</span>
                        <input name="start_date" type="date" class="form-input" />
                    </label>

                    <label class="form-field">
                        <span class="form-label">تاريخ الانتهاء</span>
                        <input name="end_date" type="date" class="form-input" />
                    </label>

                    <label class="form-field">
                        <span class="form-label">مسؤول التنفيذ</span>
                        <input name="assignee" type="text" class="form-input" />
                    </label>

                    <label class="form-field">
                        <span class="form-label">جهات مساندة</span>
                        <input name="supporting_entities" type="text" class="form-input" />
                    </label>

                    <label class="form-field full">
                        <span class="form-label">المخرج المتوقع</span>
                        <input name="expected_output" type="text" class="form-input" />
                    </label>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('priority-modal')">إلغاء</button>
                    <button type="submit" class="btn btn-primary">إضافة الأولوية</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('app-sidebar')?.classList.toggle('open');
            document.getElementById('sidebar-backdrop')?.classList.toggle('hidden');
        }

        function switchSection(sectionKey, btn) {
            ['activities', 'meetings', 'challenges', 'priorities'].forEach((key) => {
                document.getElementById(`section-${key}`)?.classList.toggle('hidden', key !== sectionKey);
            });

            document.querySelectorAll('.tab-btn').forEach((b) => {
                b.classList.toggle('active', b === btn);
            });
        }

        function openModal(id) {
            document.getElementById(id)?.classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id)?.classList.add('hidden');
        }

        function openEventModal(type) {
            const isMeeting = type === 'meeting';
            document.getElementById('event-type-input').value = type;
            document.getElementById('event-modal-title').textContent = isMeeting ?
                'إضافة اجتماع / ورشة عمل' :
                'إضافة نشاط / فعالية';
            document.getElementById('event-title-label').textContent = isMeeting ?
                'اسم الاجتماع أو ورشة العمل *' :
                'اسم النشاط / الفعالية *';
            openModal('event-modal');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                ['event-modal', 'challenge-modal', 'priority-modal'].forEach(closeModal);
            }
        });
    </script>
</body>

</html>