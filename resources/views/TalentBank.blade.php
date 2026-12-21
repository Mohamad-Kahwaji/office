<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>بنك الكفاءات — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="{{ asset('css/TalentBank.css') }}" rel="stylesheet"/>
</head>
<body class="bg-surface text-on-surface font-body min-h-[1024px]" data-stitch-vh="min-h-[1024px]===min-h-screen">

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

    $statusMap = [
        'new'          => ['label' => 'جديد',        'badge' => 'status-badge-new',          'dot' => 'status-dot-new'],
        'under_review' => ['label' => 'قيد الدراسة', 'badge' => 'status-badge-under_review', 'dot' => 'status-dot-under_review'],
        'accept'       => ['label' => 'مقبول',       'badge' => 'status-badge-accept',       'dot' => 'status-dot-accept'],
        'reject'       => ['label' => 'مرفوض',       'badge' => 'status-badge-reject',       'dot' => 'status-dot-reject'],
    ];

    $directorateNames = $talents->pluck('directorate.name')->filter()->unique()->values();
@endphp

<div class="min-h-[1024px] flex flex-col lg:flex-row" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <div class="fixed inset-0 bg-scrim/50 z-40 hidden lg:hidden" id="sidebar-backdrop" onclick="toggleSidebar()"></div>

    <!-- Permanent Right-Side Navigation Sidebar -->
    <aside class="fixed lg:static inset-y-0 right-0 z-50 w-64 shrink-0 bg-primary text-on-primary min-h-[1024px] flex flex-col justify-between transition-transform duration-surface-enter translate-x-full lg:translate-x-0" data-stitch-vh="min-h-[1024px]===min-h-screen" id="app-sidebar">
        <div class="flex flex-col">
            <div class="h-16 px-gutter-md border-b border-primary-container flex items-center justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                    <div class="w-9 h-9 rounded bg-secondary text-on-secondary flex items-center justify-center shrink-0">
                        <span aria-hidden="true" class="material-symbols-outlined text-headline-md">account_balance</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-headline text-title-md text-on-primary leading-tight" data-design-text-token="title-md">منصة الثقافة المؤسسية</span>
                        <span class="font-mono text-label-sm text-inverse-primary" data-design-text-token="label-sm">Institutional Culture Hub</span>
                    </div>
                </div>
                <button aria-label="إغلاق القائمة" class="lg:hidden text-on-primary p-1 rounded hover:bg-primary-container" onclick="toggleSidebar()" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="px-gutter-md py-gutter-sm border-b border-primary-container bg-primary-container/50">
                <div class="flex items-center justify-between text-on-primary-container">
                    <span class="font-label text-label-sm" data-design-text-token="label-sm">النطاق: إدارة الثقافة المؤسسية</span>
                    <span aria-hidden="true" class="material-symbols-outlined text-label-lg">corporate_fare</span>
                </div>
            </div>
            <nav aria-label="القائمة الرئيسية" class="p-gutter-sm flex flex-col gap-gutter-xs">
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="{{ route('index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">dashboard</span>
                    <span data-design-text-token="label-lg">لوحة التحكم الرئيسية</span>
                </a>
                <a aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-secondary text-on-secondary font-label text-label-lg" href="{{ route('talent.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">groups</span>
                    <span data-design-text-token="label-lg">بنك الكفاءات</span>
                </a>
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="../projects-programs-bank/ProjectsProgramsBank.html">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">folder_managed</span>
                    <span data-design-text-token="label-lg">بنك المشاريع والبرامج</span>
                </a>
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="../executive-dashboard/ExecutiveDashboard.html#work-reports">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">assessment</span>
                    <span data-design-text-token="label-lg">تقارير العمل</span>
                </a>
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="{{ route('attachments.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">perm_media</span>
                    <span data-design-text-token="label-lg">الاستوديو الإعلامي</span>
                </a>
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="../task-management/TaskManagement.html">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">task_alt</span>
                    <span data-design-text-token="label-lg">إدارة المهام</span>
                </a>
                <div class="my-gutter-xs border-t border-primary-container"></div>
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="{{ route('users.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">manage_accounts</span>
                    <span data-design-text-token="label-lg">إدارة المستخدمين</span>
                </a>
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="../executive-dashboard/ExecutiveDashboard.html#roles-permissions">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">admin_panel_settings</span>
                    <span data-design-text-token="label-lg">الأدوار والصلاحيات</span>
                </a>
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="../executive-dashboard/ExecutiveDashboard.html#activity-log">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">history</span>
                    <span data-design-text-token="label-lg">سجل النشاطات</span>
                </a>
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="../executive-dashboard/ExecutiveDashboard.html#institutional-settings">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">settings</span>
                    <span data-design-text-token="label-lg">إعدادات المؤسسة</span>
                </a>
            </nav>
        </div>
        <div class="p-gutter-md border-t border-primary-container">
            <div class="flex items-center justify-between text-on-primary-container">
                <span class="font-mono text-label-sm" data-design-text-token="label-sm">v2.4 • Enterprise</span>
                <span class="font-label text-label-sm" data-design-text-token="label-sm">قاعدة سرية محمية</span>
            </div>
        </div>
    </aside>

    <!-- Main Workspace Column -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Global Top Header -->
        <header class="sticky top-0 z-30 h-16 bg-surface-container-lowest border-b border-outline-variant px-gutter-md lg:px-gutter-lg flex items-center justify-between gap-gutter-md">
            <div class="flex items-center gap-gutter-md flex-1">
                <button aria-label="فتح القائمة الجانبية" class="lg:hidden p-2 rounded border border-outline-variant text-on-surface hover:bg-surface-container-low" onclick="toggleSidebar()" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined">menu</span>
                </button>
                <div class="relative w-full max-w-md">
                    <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">search</span>
                    <input class="w-full pr-10 pl-3 py-2 bg-surface-container-low border border-outline-variant rounded text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:border-secondary focus:ring-1 focus:ring-secondary" placeholder="بحث شامل في المنصة..." type="search"/>
                </div>
            </div>
            <div class="flex items-center gap-gutter-md">
                <button aria-label="مركز الإشعارات" class="relative p-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined">notifications</span>
                    <span class="absolute -top-1.5 -left-1.5 inline-flex items-center justify-center min-w-[20px] h-[20px] px-1 rounded-full bg-error text-on-error font-label text-label-sm tabular-nums">—</span>
                </button>
                <div class="h-8 w-px bg-outline-variant hidden sm:block"></div>
                <div class="hidden sm:flex items-center gap-gutter-sm">
                    <div class="w-9 h-9 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-headline text-label-lg shrink-0">{{ $userInitials }}</div>
                    <a href="{{ route('profile.edit') }}"
                       class="inline-flex items-center gap-gutter-sm px-gutter-sm py-gutter-xs rounded border border-outline-variant bg-surface-container-lowest hover:bg-surface-container-low hover:border-secondary transition-colors cursor-pointer"
                       title="عرض وتعديل الملف الشخصي">
                        <div class="flex flex-col text-right">
                            <span class="font-label text-label-md text-on-surface leading-tight" data-design-text-token="label-lg">
                                {{ $authUser?->name ?? 'المستخدم' }}
                            </span>
                            <span class="font-label text-label-sm text-secondary leading-tight" data-design-text-token="label-sm">
                                {{ $roleLabel }}
                            </span>
                        </div>
                        <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant text-headline-sm">
                            person
                        </span>
                    </a>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline-flex">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded border border-outline-variant text-on-surface-variant hover:bg-error-container hover:text-on-error-container hover:border-error transition-colors duration-state-change font-label text-label-md cursor-pointer"
                            title="تسجيل الخروج">
                        <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">logout</span>
                        <span class="hidden md:inline" data-design-text-token="label-md">تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 p-gutter-md lg:p-gutter-lg max-w-[1440px] w-full mx-auto flex flex-col gap-gutter-lg">
            @if (session('success'))
                <div class="alert-success-banner" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Header & Privacy Banner -->
            <section class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
                <div>
                    <div class="flex items-center gap-gutter-sm">
                        <h1 class="font-headline text-headline-lg text-primary" data-design-text-token="headline-lg">بنك الكفاءات</h1>
                        <span class="inline-flex items-center gap-1 px-gutter-sm py-0.5 rounded-full bg-tertiary-container text-on-tertiary-container font-label text-label-sm">
                            <span aria-hidden="true" class="material-symbols-outlined text-label-lg">lock</span>
                            سجل سري محمي بالصلاحيات
                        </span>
                    </div>
                    <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">قاعدة بيانات المرشحين والمتخصصين والخبراء والمتطوعين المساهمين في أنشطة الثقافة المؤسسية.</p>
                </div>
                <a href="{{ route('talent.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm bg-secondary text-on-secondary rounded font-label text-label-lg hover:bg-on-secondary-container transition-colors" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">person_add</span>
                    <span data-design-text-token="label-lg">إضافة كفاءة جديدة</span>
                </a>
            </section>

            <!-- Talent Bank Dashboard: 4 KPIs + Specialization Distribution -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-stretch">
                <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-gutter-md">
                    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm">
                        <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">إجمالي الكفاءات المسجلة</span>
                        <span id="kpi-total" class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">{{ $talents->count() }}</span>
                    </article>
                    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm">
                        <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">المرشحون الجدد</span>
                        <span id="kpi-new" class="font-headline text-headline-lg text-tertiary tabular-nums" data-design-text-token="headline-lg">{{ $talents->where('status', 'new')->count() }}</span>
                    </article>
                    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm">
                        <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">قيد الدراسة</span>
                        <span id="kpi-under_review" class="font-headline text-headline-lg text-warning tabular-nums" data-design-text-token="headline-lg">{{ $talents->where('status', 'under_review')->count() }}</span>
                    </article>
                    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm">
                        <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">المرشحون المعتمدون</span>
                        <span id="kpi-accept" class="font-headline text-headline-lg text-success tabular-nums" data-design-text-token="headline-lg">{{ $talents->where('status', 'accept')->count() }}</span>
                    </article>
                </div>

                <!-- Specialization Distribution -->
                <article class="lg:col-span-5 bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm">
                    <h2 class="font-title text-title-md text-primary" data-design-text-token="title-md">توزيع الكفاءات حسب الاختصاص</h2>
                    <div class="grid grid-cols-2 gap-gutter-sm">
                        @forelse ($talents->groupBy(fn ($t) => $t->specialization?->name ?? 'غير محدد')->take(4) as $specName => $items)
                            <div class="flex items-center justify-between p-gutter-xs rounded bg-surface-container-low">
                                <span class="font-body text-body-sm text-on-surface truncate" data-design-text-token="body-sm">{{ $specName }}</span>
                                <span class="font-mono text-mono-sm text-secondary font-semibold tabular-nums" data-design-text-token="mono-sm">{{ $items->count() }}</span>
                            </div>
                        @empty
                            <div class="col-span-2 text-body-sm text-on-surface-variant">لا توجد بيانات بعد</div>
                        @endforelse
                    </div>
                </article>
            </section>

            <!-- Search & Multi-Filter Directory -->
            <section class="bg-surface-container-lowest border border-outline-variant rounded-lg">
                <div class="p-gutter-md border-b border-outline-variant bg-surface-container-low rounded-t-lg flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">
                    <div class="relative flex-1 max-w-md">
                        <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">search</span>
                        <input class="w-full pr-10 pl-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface focus:border-secondary focus:ring-1 focus:ring-secondary" id="talent-search" oninput="filterTalents()" placeholder="ابحث بالاسم، المؤهل، الاختصاص، المهارات، أو المديرية..." type="search"/>
                    </div>
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <select aria-label="تصفية حسب الحالة" class="px-gutter-md py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-sm text-on-surface focus:border-secondary" id="status-filter" onchange="filterTalents()">
                            <option value="">كل الحالات</option>
                            <option value="new">جديد</option>
                            <option value="under_review">قيد الدراسة</option>
                            <option value="accept">مقبول</option>
                            <option value="reject">مرفوض</option>
                        </select>
                        <select aria-label="تصفية حسب المديرية" class="px-gutter-md py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-sm text-on-surface focus:border-secondary" id="directorate-filter" onchange="filterTalents()">
                            <option value="">كل المديريات والجهات</option>
                            @foreach ($directorateNames as$dirName)
                                <option value="{{ $dirName }}">{{ $dirName }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="p-gutter-md">
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter-md" id="talent-grid">
                        @foreach ($talents as$talent)
                            @php
                                $currentStatus = $statusMap[$talent->status] ?? $statusMap['new'];$driveUrl      = $talent->cv_url ?? $talent->drive_url ?? null;
                            @endphp

                            <article data-status="{{ $talent->status }}" data-dir="{{ $talent->directorate?->name ?? '' }}" class="talent-card bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
                                <header class="flex items-start justify-between gap-gutter-sm">
                                    <div class="flex items-center gap-gutter-sm min-w-0">
                                        <div class="w-12 h-12 shrink-0 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-headline text-headline-sm">
                                            {{ mb_substr($talent->full_name, 0, 1) }}
                                        </div>
                                        <div class="min-w-0">
                                            <h3 class="font-headline text-headline-sm text-primary truncate">{{ $talent->full_name }}</h3>
                                            <p class="text-body-sm text-on-surface-variant truncate">{{ $talent->qualification?->name ?? '—' }}</p>
                                        </div>
                                    </div>

                                    <!-- قائمة تغيير الحالة الملوّنة -->
                                    <div class="status-dropdown shrink-0"
                                         data-url="{{ route('talent.updateStatus', $talent->id) }}"
                                         data-current="{{ $talent->status }}">
                                        <button type="button"
                                                onclick="toggleStatusMenu(this)"
                                                class="status-trigger {{ $currentStatus['badge'] }}">
                                            <span class="status-label">{{ $currentStatus['label'] }}</span>
                                            <span aria-hidden="true" class="material-symbols-outlined status-chevron">expand_more</span>
                                        </button>

                                        <div class="status-menu hidden">
                                            @foreach ($statusMap as $key =>$info)
                                                <button type="button"
                                                        onclick="changeTalentStatus(this, '{{ $key }}')"
                                                        data-value="{{ $key }}"
                                                        class="status-option">
                                                    <span class="status-option-label">
                                                        <span class="status-dot {{ $info['dot'] }}"></span>
                                                        <span>{{ $info['label'] }}</span>
                                                    </span>
                                                    <span class="status-check material-symbols-outlined text-primary {{ $talent->status ===$key ? '' : 'hidden' }}">check</span>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </header>

                                <dl class="grid grid-cols-2 gap-gutter-md text-body-sm">
                                    <div>
                                        <dt class="text-label-md text-on-surface-variant">الاختصاص</dt>
                                        <dd class="text-on-surface">{{ $talent->specialization?->name ?? '—' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-label-md text-on-surface-variant">سنوات الخبرة</dt>
                                        <dd class="text-on-surface">{{ $talent->experience_years }} سنوات</dd>
                                    </div>
                                    <div>
                                        <dt class="text-label-md text-on-surface-variant">المديرية</dt>
                                        <dd class="text-on-surface">{{ $talent->directorate?->name ?? '—' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-label-md text-on-surface-variant">المهارة</dt>
                                        <dd>
                                            <span class="inline-block px-gutter-sm py-1 rounded-full bg-secondary-container text-on-secondary-container text-label-md">
                                                {{ $talent->skill?->name ?? '—' }}
                                            </span>
                                        </dd>
                                    </div>
                                </dl>

                                <!-- شريط المعاينة والتحميل المباشر من Google Drive -->
                                @if ($driveUrl)
                                    <div class="talent-drive-bar">
                                        <span class="talent-drive-label">
                                            <span aria-hidden="true" class="material-symbols-outlined">description</span>
                                            <span>السيرة الذاتية</span>
                                        </span>
                                        <div class="drive-actions">
                                            <a href="{{ $driveUrl }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="drive-link"
                                               title="معاينة الملف على Google Drive">
                                                <span aria-hidden="true" class="material-symbols-outlined">visibility</span>
                                                <span>معاينة</span>
                                            </a>
                                            <a href="{{ $talent->download_url }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="drive-download-link"
                                               title="تحميل الملف مباشرة">
                                                <span aria-hidden="true" class="material-symbols-outlined">download</span>
                                                <span>تحميل</span>
                                            </a>
                                        </div>
                                    </div>
                                @endif

                                <footer class="flex items-center justify-between pt-gutter-md border-t border-outline-variant">
                                    <time class="text-label-md text-on-surface-variant">{{ $talent->created_at?->format('Y-m-d') }}</time>
                                    <div class="flex items-center gap-gutter-sm">
                                        <a href="{{ route('talent.edit', $talent->id) }}" class="text-label-md text-primary hover:underline">تعديل</a>
                                        <a href="{{ route('talent.show', $talent->id) }}" class="text-label-md text-secondary hover:underline">عرض الملف</a>
                                    </div>
                                </footer>
                            </article>
                        @endforeach
                    </div>

                    <p class="p-gutter-lg text-center text-on-surface-variant {{ $talents->isEmpty() ? '' : 'hidden' }}" id="talent-empty">لا توجد بيانات</p>
                </div>

                <div class="p-gutter-md border-t border-outline-variant bg-surface-container-low rounded-b-lg flex items-center justify-between">
                    <span id="talent-count-label" class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">
                        عرض {{ $talents->count() }} من أصل {{ $talents->count() }} مرشحاً
                    </span>
                </div>
            </section>
        </main>
    </div>
</div>

<script src="{{ asset('js/TalentBank.js') }}"></script>
</body>
</html>
