<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>بنك المشاريع والبرامج — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="{{ asset('css/ProjectsProgramsBank.css') }}" rel="stylesheet"/>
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

    $projectCategories = [
        'proposed'  => ['label' => 'مقترح',   'full' => 'المشاريع المقترحة',   'badge' => 'cat-badge-proposed'],
        'future'    => ['label' => 'مستقبلي', 'full' => 'المشاريع المستقبلية', 'badge' => 'cat-badge-future'],
        'postponed' => ['label' => 'مؤجل',    'full' => 'المشاريع المؤجلة',    'badge' => 'cat-badge-postponed'],
        'completed' => ['label' => 'منتهي',   'full' => 'المشاريع المنتهية',   'badge' => 'cat-badge-completed'],
    ];

    $docCategories = [
        'guidelines'           => 'أدلة استرشادية',
        'training_programs'    => 'برامج تدريبية',
        'regulations_charters' => 'لوائح ومواثيق',
    ];

    $openCreateProject = $errors->createProject->any();
    $openCreateDoc     = $errors->createDocument->any();

    $activeTab = session('active_tab', request('tab', 'current'));
    if ($openCreateDoc || $errors->updateDocument->any()) {
        $activeTab = 'programs';
    }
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
                        <span class="font-headline text-title-md text-on-primary leading-tight">منصة الثقافة المؤسسية</span>
                        <span class="font-mono text-label-sm text-inverse-primary">Institutional Culture Hub</span>
                    </div>
                </div>
                <button aria-label="إغلاق القائمة" class="lg:hidden text-on-primary p-1 rounded hover:bg-primary-container" onclick="toggleSidebar()" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="px-gutter-md py-gutter-sm border-b border-primary-container bg-primary-container/50">
                <div class="flex items-center justify-between text-on-primary-container">
                    <span class="font-label text-label-sm">النطاق: إدارة الثقافة المؤسسية</span>
                    <span aria-hidden="true" class="material-symbols-outlined text-label-lg">corporate_fare</span>
                </div>
            </div>
            <nav aria-label="القائمة الرئيسية" class="p-gutter-sm flex flex-col gap-gutter-xs">
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="{{ route('index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">dashboard</span>
                    <span>لوحة التحكم الرئيسية</span>
                </a>
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="{{ route('talent.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">groups</span>
                    <span>بنك الكفاءات</span>
                </a>
                <a aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-secondary text-on-secondary font-label text-label-lg" href="{{ route('projects.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">folder_managed</span>
                    <span>بنك المشاريع والبرامج</span>
                </a>
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="{{ route('attachments.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">perm_media</span>
                    <span>الاستوديو الإعلامي</span>
                </a>
                <div class="my-gutter-xs border-t border-primary-container"></div>
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="{{ route('users.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">manage_accounts</span>
                    <span>إدارة المستخدمين</span>
                </a>
            </nav>
        </div>
        <div class="p-gutter-md border-t border-primary-container">
            <div class="flex items-center justify-between text-on-primary-container">
                <span class="font-mono text-label-sm">v2.4 • Enterprise</span>
                <span class="font-label text-label-sm">بنية موحدة</span>
            </div>
        </div>
        <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="{{ route('reports.index') }}">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">assessment</span>
    <span>تقارير العمل</span>
</a>
    </aside>

    <!-- Main Workspace Column -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Global Top Header -->
        <header class="sticky top-0 z-30 h-16 bg-surface-container-lowest border-b border-outline-variant px-gutter-md lg:px-gutter-lg flex items-center justify-between gap-gutter-md">
            <div class="flex items-center gap-gutter-md flex-1">
                <button aria-label="فتح القائمة الجانبية" class="lg:hidden p-2 rounded border border-outline-variant text-on-surface" onclick="toggleSidebar()" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined">menu</span>
                </button>
                <div class="relative w-full max-w-md">
                    <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">search</span>
                    <input id="global-bank-search" oninput="filterCurrentProjects()" class="w-full pr-10 pl-3 py-2 bg-surface-container-low border border-outline-variant rounded text-body-md text-on-surface focus:bg-surface-container-lowest focus:border-secondary" placeholder="ابحث في المشاريع الحالية..." type="search"/>
                </div>
            </div>
            <div class="flex items-center gap-gutter-md">
                <div class="hidden sm:flex items-center gap-gutter-sm">
                    <div class="w-9 h-9 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-headline text-label-lg shrink-0">{{ $userInitials }}</div>
                    <a href="{{ route('profile.edit') }}"
                       class="inline-flex items-center gap-gutter-sm px-gutter-sm py-gutter-xs rounded border border-outline-variant bg-surface-container-lowest hover:bg-surface-container-low hover:border-secondary transition-colors cursor-pointer"
                       title="عرض وتعديل الملف الشخصي">
                        <div class="flex flex-col text-right">
                            <span class="font-label text-label-md text-on-surface leading-tight">{{ $authUser?->name ?? 'المستخدم' }}</span>
                            <span class="font-label text-label-sm text-secondary leading-tight">{{ $roleLabel }}</span>
                        </div>
                        <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant text-headline-sm">person</span>
                    </a>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline-flex">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded border border-outline-variant text-on-surface-variant hover:bg-error-container hover:text-on-error-container hover:border-error transition-colors font-label text-label-md cursor-pointer"
                            title="تسجيل الخروج">
                        <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">logout</span>
                        <span class="hidden md:inline">تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 p-gutter-md lg:p-gutter-lg max-w-[1440px] w-full mx-auto flex flex-col gap-gutter-lg">
            <!-- رسائل التنبيه -->
            @if (session('success'))
                <div class="alert-success-banner" role="alert">
                    <span aria-hidden="true" class="material-symbols-outlined">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->updateProject->any() || $errors->updateDocument->any())
                <div class="alert-error-banner" role="alert">
                    <span aria-hidden="true" class="material-symbols-outlined">error</span>
                    <div>
                        @foreach ($errors->updateProject->all() as $err)
                            <div>{{ $err }}</div>
                        @endforeach
                        @foreach ($errors->updateDocument->all() as $err)
                            <div>{{ $err }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Module Header + 3-Section Tabs -->
            <section class="flex flex-col gap-gutter-md">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
                    <div>
                        <h1 class="font-headline text-headline-lg text-primary">بنك المشاريع والبرامج</h1>
                        <p class="font-body text-body-md text-on-surface-variant">إدارة المشاريع الحالية، الأرشيف الموحد للمشاريع الأخرى، ومستودع ملفات البرامج عبر Google Drive.</p>
                    </div>
                    <button class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm bg-primary text-on-primary rounded font-label text-label-lg hover:bg-primary-container" onclick="openProjectModal()" type="button">
                        <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">add</span>
                        <span>إضافة مشروع جديد</span>
                    </button>
                </div>

                <!-- 3 Exact Section Tabs -->
                <div aria-label="أقسام بنك المشاريع والبرامج" class="flex flex-wrap gap-gutter-xs border-b border-outline-variant" role="tablist">
                    <button id="tab-btn-current"
                            aria-selected="{{ $activeTab === 'current' ? 'true' : 'false' }}"
                            class="tab-btn px-gutter-lg py-gutter-sm font-label text-label-lg border-b-2 {{ $activeTab === 'current' ? 'border-secondary text-primary bg-surface-container-lowest rounded-t' : 'border-transparent text-on-surface-variant hover:text-primary' }}"
                            onclick="switchTab('current', this)"
                            role="tab"
                            type="button">
                        1. المشاريع الحالية ({{ $currentProjects->count() }})
                    </button>
                    <button id="tab-btn-archive"
                            aria-selected="{{ $activeTab === 'archive' ? 'true' : 'false' }}"
                            class="tab-btn px-gutter-lg py-gutter-sm font-label text-label-lg border-b-2 {{ $activeTab === 'archive' ? 'border-secondary text-primary bg-surface-container-lowest rounded-t' : 'border-transparent text-on-surface-variant hover:text-primary' }}"
                            onclick="switchTab('archive', this)"
                            role="tab"
                            type="button">
                        2. المشاريع الأخرى (الأرشيف الموحد — {{ $archivedProjects->count() }})
                    </button>
                    <button id="tab-btn-programs"
                            aria-selected="{{ $activeTab === 'programs' ? 'true' : 'false' }}"
                            class="tab-btn px-gutter-lg py-gutter-sm font-label text-label-lg border-b-2 {{ $activeTab === 'programs' ? 'border-secondary text-primary bg-surface-container-lowest rounded-t' : 'border-transparent text-on-surface-variant hover:text-primary' }}"
                            onclick="switchTab('programs', this)"
                            role="tab"
                            type="button">
                        3. بنك البرامج (مستودع الملفات — {{ $documents->count() }})
                    </button>
                </div>
            </section>

            <!-- ===================================================== -->
            <!-- SECTION 1: المشاريع الحالية                            -->
            <!-- ===================================================== -->
            <section class="{{ $activeTab === 'current' ? 'flex' : 'hidden' }} flex-col gap-gutter-md" id="tab-current">
                <!-- بطاقات الإحصائيات السريعة -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md">
                    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-1">
                        <span class="font-label text-label-md text-on-surface-variant">إجمالي المشاريع الحالية</span>
                        <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $currentProjects->count() }}</span>
                    </article>
                    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-1">
                        <span class="font-label text-label-md text-on-surface-variant">مشاريع مقترحة / مستقبلية</span>
                        <span class="font-headline text-headline-lg text-secondary tabular-nums">{{ $currentProjects->whereIn('category', ['proposed', 'future'])->count() }}</span>
                    </article>
                    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-1">
                        <span class="font-label text-label-md text-on-surface-variant">مشاريع منتهية</span>
                        <span class="font-headline text-headline-lg text-success tabular-nums">{{ $currentProjects->where('category', 'completed')->count() }}</span>
                    </article>
                    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-1">
                        <span class="font-label text-label-md text-on-surface-variant">مشاريع مؤجلة</span>
                        <span class="font-headline text-headline-lg text-tertiary tabular-nums">{{ $currentProjects->where('category', 'postponed')->count() }}</span>
                    </article>
                </div>

                <!-- بطاقات المشاريع -->
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter-md items-stretch" id="current-projects-grid">
                    @forelse ($currentProjects as $project)
                        @php
                            $catInfo = $projectCategories[$project->category] ?? $projectCategories['proposed'];
                        @endphp

                        <article class="current-project-card bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-md">
                            <div class="flex flex-col gap-gutter-sm">
                                <div class="flex items-start justify-between gap-gutter-sm">
                                    <h2 class="font-headline text-headline-sm text-primary">{{ $project->title }}</h2>
                                    <span class="cat-badge {{ $catInfo['badge'] }} shrink-0">{{ $catInfo['label'] }}</span>
                                </div>
                                <p class="font-body text-body-sm text-on-surface-variant">
                                    {{ $project->description ?: 'لا يوجد وصف مضاف لهذا المشروع.' }}
                                </p>
                                <div class="text-body-sm text-on-surface-variant flex flex-col gap-1">
                                    <span><strong>الجهة المستفيدة:</strong> {{ $project->beneficiary ?: '—' }}</span>
                                    <span><strong>المديرية:</strong> {{ $project->directorate?->name ?? '—' }}</span>
                                    <span><strong>المسؤول:</strong> {{ $project->manager_name ?: '—' }}</span>
                                    <span><strong>الفترة:</strong> {{ $project->start_date?->format('Y-m-d') ?? '—' }} إلى {{ $project->end_date?->format('Y-m-d') ?? '—' }}</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
                                <button type="button"
                                        class="flex-1 py-gutter-xs px-gutter-sm border border-outline-variant rounded font-label text-label-md text-primary hover:bg-surface-container-low"
                                        data-update-url="{{ route('projects.update', $project->id) }}"
                                        data-archive-url="{{ route('projects.toggleArchive', $project->id) }}"
                                        data-delete-url="{{ route('projects.destroy', $project->id) }}"
                                        data-title="{{ $project->title }}"
                                        data-description="{{ $project->description }}"
                                        data-beneficiary="{{ $project->beneficiary }}"
                                        data-directorate-id="{{ $project->directorate_id }}"
                                        data-manager-name="{{ $project->manager_name }}"
                                        data-category="{{ $project->category }}"
                                        data-start-date="{{ $project->start_date?->format('Y-m-d') }}"
                                        data-end-date="{{ $project->end_date?->format('Y-m-d') }}"
                                        data-is-archived="0"
                                        onclick="openProjectDetail(this)">
                                    تفاصيل وتعديل
                                </button>

                                <form action="{{ route('projects.toggleArchive', $project->id) }}" method="POST" class="inline-flex">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="btn-action btn-transfer"
                                            title="نقل إلى الأرشيف الموحد">
                                        <span aria-hidden="true" class="material-symbols-outlined">archive</span>
                                        <span>أرشفة</span>
                                    </button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg text-center text-on-surface-variant">
                            لا توجد مشاريع حالية بعد. اضغط على «إضافة مشروع جديد» للبدء.
                        </div>
                    @endforelse
                </div>

                <p id="current-empty-search" class="hidden bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg text-center text-on-surface-variant">
                    لا توجد مشاريع مطابقة للبحث.
                </p>
            </section>

            <!-- ===================================================== -->
            <!-- SECTION 2: المشاريع الأخرى (الأرشيف الموحد)            -->
            <!-- ===================================================== -->
            <section class="{{ $activeTab === 'archive' ? 'flex' : 'hidden' }} flex-col gap-gutter-md" id="tab-archive">
                <div class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden">
                    <div class="p-gutter-md border-b border-outline-variant bg-surface-container-low flex flex-wrap items-center justify-between gap-gutter-md">
                        <div class="relative w-full sm:w-80">
                            <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">search</span>
                            <input id="archive-search" oninput="filterArchiveRows()" class="w-full pr-10 pl-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md" placeholder="ابحث في الأرشيف الموحد..." type="search"/>
                        </div>
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <select id="archive-cat" onchange="filterArchiveRows()" aria-label="تصنيف المشروع المؤرشف" class="px-gutter-md py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-sm">
                                <option value="">كل التصنيفات</option>
                                @foreach ($projectCategories as $key => $info)
                                    <option value="{{ $key }}">{{ $info['full'] }}</option>
                                @endforeach
                            </select>
                            <input id="archive-month" onchange="filterArchiveRows()" aria-label="تصفية بالتاريخ" class="px-gutter-md py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-sm" type="month"/>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-right border-collapse">
                            <thead class="bg-surface-container-low border-b border-outline-variant">
                                <tr>
                                    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant">اسم المشروع</th>
                                    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant">التصنيف</th>
                                    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant">المديرية</th>
                                    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant">التاريخ</th>
                                    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant">إجراء النقل والإدارة</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant" id="archive-tbody">
                                @forelse ($archivedProjects as $project)
                                    @php
                                        $catInfo = $projectCategories[$project->category] ?? $projectCategories['proposed'];
                                        $dateRef = $project->start_date ?? $project->created_at;
                                    @endphp

                                    <tr class="archive-row"
                                        data-category="{{ $project->category }}"
                                        data-month="{{ $dateRef?->format('Y-m') ?? '' }}">
                                        <td class="px-gutter-md py-gutter-sm">
                                            <div class="font-label text-body-md text-primary font-semibold">{{ $project->title }}</div>
                                            @if ($project->manager_name)
                                                <div class="text-body-sm text-on-surface-variant">المسؤول: {{ $project->manager_name }}</div>
                                            @endif
                                        </td>
                                        <td class="px-gutter-md py-gutter-sm">
                                            <span class="cat-badge {{ $catInfo['badge'] }}">{{ $catInfo['full'] }}</span>
                                        </td>
                                        <td class="px-gutter-md py-gutter-sm text-body-sm text-on-surface-variant">
                                            {{ $project->directorate?->name ?? '—' }}
                                        </td>
                                        <td class="px-gutter-md py-gutter-sm font-mono text-body-sm text-on-surface-variant">
                                            {{ $dateRef?->format('Y-m-d') ?? '—' }}
                                        </td>
                                        <td class="px-gutter-md py-gutter-sm">
                                            <div class="actions-group">
                                                <form action="{{ route('projects.toggleArchive', $project->id) }}" method="POST" class="inline-flex">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn-action btn-save">
                                                        <span aria-hidden="true" class="material-symbols-outlined">unarchive</span>
                                                        <span>نقل للحالية</span>
                                                    </button>
                                                </form>

                                                <button type="button"
                                                        class="btn-action btn-edit"
                                                        data-update-url="{{ route('projects.update', $project->id) }}"
                                                        data-archive-url="{{ route('projects.toggleArchive', $project->id) }}"
                                                        data-delete-url="{{ route('projects.destroy', $project->id) }}"
                                                        data-title="{{ $project->title }}"
                                                        data-description="{{ $project->description }}"
                                                        data-beneficiary="{{ $project->beneficiary }}"
                                                        data-directorate-id="{{ $project->directorate_id }}"
                                                        data-manager-name="{{ $project->manager_name }}"
                                                        data-category="{{ $project->category }}"
                                                        data-start-date="{{ $project->start_date?->format('Y-m-d') }}"
                                                        data-end-date="{{ $project->end_date?->format('Y-m-d') }}"
                                                        data-is-archived="1"
                                                        onclick="openProjectDetail(this)">
                                                    <span aria-hidden="true" class="material-symbols-outlined">edit</span>
                                                    <span>تعديل</span>
                                                </button>

                                                <form action="{{ route('projects.destroy', $project->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('هل أنت متأكد من حذف هذا المشروع نهائياً؟');"
                                                      class="inline-flex">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action btn-delete">
                                                        <span aria-hidden="true" class="material-symbols-outlined">delete</span>
                                                        <span>حذف</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="p-gutter-lg text-center text-on-surface-variant" colspan="5">لا توجد مشاريع في الأرشيف الموحد حالياً.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <p id="archive-empty-filter" class="hidden p-gutter-lg text-center text-on-surface-variant">لا توجد نتائج مطابقة للبحث أو التصفية.</p>
                </div>
            </section>

            <!-- ===================================================== -->
            <!-- SECTION 3: بنك البرامج (مستودع روابط Google Drive)    -->
            <!-- ===================================================== -->
            <section class="{{ $activeTab === 'programs' ? 'flex' : 'hidden' }} flex-col gap-gutter-md" id="tab-programs">
                <div class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden">
                    <div class="p-gutter-md border-b border-outline-variant bg-surface-container-low flex flex-wrap items-center justify-between gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-gutter-sm flex-1">
                            <div class="relative w-full sm:w-72">
                                <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">search</span>
                                <input class="w-full pr-10 pl-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md" id="doc-search" oninput="filterDocs()" placeholder="ابحث باسم الملف أو التصنيف..." type="search"/>
                            </div>
                            <select aria-label="تصنيف الملف" class="px-gutter-md py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-sm" id="doc-cat" onchange="filterDocs()">
                                <option value="">كل التصنيفات</option>
                                @foreach ($docCategories as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="button"
                                onclick="openDocModal()"
                                class="inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm bg-secondary text-on-secondary rounded font-label text-label-md cursor-pointer hover:bg-on-secondary-container">
                            <span aria-hidden="true" class="material-symbols-outlined text-title-md">add_link</span>
                            <span>إضافة ملف برنامج (Google Drive)</span>
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-right border-collapse">
                            <thead class="bg-surface-container-low border-b border-outline-variant">
                                <tr>
                                    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant" style="width: 26%;">اسم الملف</th>
                                    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant" style="width: 18%;">التصنيف</th>
                                    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant" style="width: 12%;">تاريخ الإضافة</th>
                                    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant" style="width: 22%;">ملف Google Drive</th>
                                    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant" style="width: 22%;">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant" id="doc-tbody">
                                @forelse ($documents as $doc)
                                    <tr class="doc-row" data-id="{{ $doc->id }}" data-category="{{ $doc->category }}">
                                        <!-- اسم الملف -->
                                        <td class="px-gutter-md py-gutter-sm">
                                            <span class="doc-view font-label text-body-md text-primary font-semibold">{{ $doc->title }}</span>
                                            <input type="text"
                                                   name="title"
                                                   form="edit-doc-form-{{ $doc->id }}"
                                                   value="{{ $doc->title }}"
                                                   data-original="{{ $doc->title }}"
                                                   class="doc-edit hidden inline-input"
                                                   required/>
                                        </td>

                                        <!-- التصنيف -->
                                        <td class="px-gutter-md py-gutter-sm">
                                            <span class="doc-view doc-cat-badge">{{ $docCategories[$doc->category] ?? $doc->category }}</span>
                                            <select name="category"
                                                    form="edit-doc-form-{{ $doc->id }}"
                                                    data-original="{{ $doc->category }}"
                                                    class="doc-edit hidden inline-input">
                                                @foreach ($docCategories as $key => $label)
                                                    <option value="{{ $key }}" @selected($doc->category === $key)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </td>

                                        <!-- تاريخ الإضافة -->
                                        <td class="px-gutter-md py-gutter-sm font-mono text-body-sm text-on-surface-variant">
                                            {{ $doc->created_at?->format('Y-m-d') ?? '—' }}
                                        </td>

                                        <!-- معاينة وتحميل مباشر -->
                                        <td class="px-gutter-md py-gutter-sm">
                                            <div class="doc-view drive-actions">
                                                <a href="{{ $doc->file_path }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="drive-link">
                                                    <span aria-hidden="true" class="material-symbols-outlined">visibility</span>
                                                    <span>معاينة</span>
                                                </a>
                                                <a href="{{ $doc->download_url ?? $doc->file_path }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="drive-download-link">
                                                    <span aria-hidden="true" class="material-symbols-outlined">download</span>
                                                    <span>تحميل</span>
                                                </a>
                                            </div>
                                            <input type="url"
                                                   dir="ltr"
                                                   name="file_path"
                                                   form="edit-doc-form-{{ $doc->id }}"
                                                   value="{{ $doc->file_path }}"
                                                   data-original="{{ $doc->file_path }}"
                                                   class="doc-edit hidden inline-input"
                                                   required/>
                                        </td>

                                        <!-- الإجراءات -->
                                        <td class="px-gutter-md py-gutter-sm">
                                            <form id="edit-doc-form-{{ $doc->id }}"
                                                  action="{{ route('program_documents.update', $doc->id) }}"
                                                  method="POST"
                                                  class="hidden">
                                                @csrf
                                                @method('PUT')
                                            </form>

                                            <div class="doc-view actions-group">
                                                <button type="button" onclick="enableDocEdit({{ $doc->id }})" class="btn-action btn-edit">
                                                    <span aria-hidden="true" class="material-symbols-outlined">edit</span>
                                                    <span>تعديل</span>
                                                </button>

                                                <form action="{{ route('program_documents.destroy', $doc->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('هل أنت متأكد من حذف هذا الملف؟');"
                                                      class="inline-flex">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action btn-delete">
                                                        <span aria-hidden="true" class="material-symbols-outlined">delete</span>
                                                        <span>حذف</span>
                                                    </button>
                                                </form>
                                            </div>

                                            <div class="doc-edit hidden actions-group">
                                                <button type="submit" form="edit-doc-form-{{ $doc->id }}" class="btn-action btn-save">
                                                    <span aria-hidden="true" class="material-symbols-outlined">check</span>
                                                    <span>حفظ</span>
                                                </button>
                                                <button type="button" onclick="cancelDocEdit({{ $doc->id }})" class="btn-action btn-cancel">
                                                    <span aria-hidden="true" class="material-symbols-outlined">close</span>
                                                    <span>إلغاء</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="p-gutter-lg text-center text-on-surface-variant" colspan="5">لا توجد ملفات مضافة في بنك البرامج بعد.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <p id="doc-empty-filter" class="hidden p-gutter-lg text-center text-on-surface-variant">لا توجد ملفات مطابقة للبحث أو التصنيف.</p>
                </div>
            </section>
        </main>
    </div>
</div>

<!-- ===================================================== -->
<!-- Modal 1: إضافة مشروع جديد                             -->
<!-- ===================================================== -->
<div class="{{ $openCreateProject ? '' : 'hidden' }} fixed inset-0 z-50 bg-scrim/60 flex items-center justify-center p-gutter-md overflow-y-auto"
     id="project-modal"
     onclick="if (event.target.id === 'project-modal') closeProjectModal()">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden">
        <header class="px-gutter-lg py-gutter-md border-b border-outline-variant bg-surface-container-low flex items-center justify-between">
            <h2 class="font-headline text-headline-md text-primary">إضافة مشروع جديد</h2>
            <button class="p-1.5 rounded hover:bg-surface-container" onclick="closeProjectModal()" type="button">
                <span aria-hidden="true" class="material-symbols-outlined">close</span>
            </button>
        </header>

        <form action="{{ route('projects.store') }}" method="POST" class="p-gutter-lg overflow-y-auto grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
            @csrf

            <label class="flex flex-col gap-gutter-xs md:col-span-2">
                <span class="font-label text-label-md">اسم المشروع *</span>
                <input name="title" value="{{ old('title') }}" class="rounded border-outline-variant text-body-md" required type="text"/>
                @error('title', 'createProject') <small class="text-body-sm text-error">{{ $message }}</small> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs md:col-span-2">
                <span class="font-label text-label-md">وصف المشروع</span>
                <textarea name="description" class="rounded border-outline-variant text-body-md" rows="2">{{ old('description') }}</textarea>
                @error('description', 'createProject') <small class="text-body-sm text-error">{{ $message }}</small> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">التصنيف *</span>
                <select name="category" class="rounded border-outline-variant text-body-md" required>
                    @foreach ($projectCategories as $key => $info)
                        <option value="{{ $key }}" @selected(old('category') === $key)>{{ $info['full'] }}</option>
                    @endforeach
                </select>
                @error('category', 'createProject') <small class="text-body-sm text-error">{{ $message }}</small> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">المديرية</span>
                <select name="directorate_id" class="rounded border-outline-variant text-body-md">
                    <option value="">— اختر المديرية —</option>
                    @foreach ($directorates as $dir)
                        <option value="{{ $dir->id }}" @selected(old('directorate_id') == $dir->id)>{{ $dir->name }}</option>
                    @endforeach
                </select>
                @error('directorate_id', 'createProject') <small class="text-body-sm text-error">{{ $message }}</small> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">الجهة المستفيدة</span>
                <input name="beneficiary" value="{{ old('beneficiary') }}" placeholder="مثال: كافة المديريات" class="rounded border-outline-variant text-body-md" type="text"/>
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">المسؤول عن المشروع</span>
                <input name="manager_name" value="{{ old('manager_name') }}" class="rounded border-outline-variant text-body-md" type="text"/>
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">تاريخ البداية</span>
                <input name="start_date" value="{{ old('start_date') }}" class="rounded border-outline-variant text-body-md" type="date"/>
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">تاريخ النهاية</span>
                <input name="end_date" value="{{ old('end_date') }}" class="rounded border-outline-variant text-body-md" type="date"/>
                @error('end_date', 'createProject') <small class="text-body-sm text-error">{{ $message }}</small> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs md:col-span-2">
                <span class="font-label text-label-md">موقع الحفظ</span>
                <select name="is_archived" class="rounded border-outline-variant text-body-md">
                    <option value="0" @selected(old('is_archived', '0') == '0')>المشاريع الحالية</option>
                    <option value="1" @selected(old('is_archived') == '1')>الأرشيف الموحد</option>
                </select>
            </label>

            <div class="md:col-span-2 flex justify-end gap-gutter-sm pt-gutter-md border-t border-outline-variant">
                <button class="px-gutter-md py-gutter-sm border border-outline-variant rounded font-label text-label-lg" onclick="closeProjectModal()" type="button">إلغاء</button>
                <button class="px-gutter-lg py-gutter-sm bg-primary text-on-primary rounded font-label text-label-lg hover:bg-primary-container" type="submit">حفظ المشروع</button>
            </div>
        </form>
    </div>
</div>

<!-- ===================================================== -->
<!-- Modal 2: تفاصيل وتعديل المشروع                        -->
<!-- ===================================================== -->
<div class="hidden fixed inset-0 z-50 bg-scrim/60 flex items-center justify-center p-gutter-md overflow-y-auto"
     id="project-detail-modal"
     onclick="if (event.target.id === 'project-detail-modal') closeProjectDetail()">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden">
        <header class="px-gutter-lg py-gutter-md border-b border-outline-variant bg-surface-container-low flex items-center justify-between">
            <h2 class="font-headline text-headline-md text-primary">تفاصيل وتعديل المشروع</h2>
            <button class="p-1.5 rounded hover:bg-surface-container" onclick="closeProjectDetail()" type="button">
                <span aria-hidden="true" class="material-symbols-outlined">close</span>
            </button>
        </header>

        <form id="edit-project-form" method="POST" class="p-gutter-lg overflow-y-auto grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
            @csrf
            @method('PUT')

            <label class="flex flex-col gap-gutter-xs md:col-span-2">
                <span class="font-label text-label-md">اسم المشروع *</span>
                <input id="edit-title" name="title" class="rounded border-outline-variant text-body-md" required type="text"/>
            </label>

            <label class="flex flex-col gap-gutter-xs md:col-span-2">
                <span class="font-label text-label-md">وصف المشروع</span>
                <textarea id="edit-description" name="description" class="rounded border-outline-variant text-body-md" rows="2"></textarea>
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">التصنيف *</span>
                <select id="edit-category" name="category" class="rounded border-outline-variant text-body-md" required>
                    @foreach ($projectCategories as $key => $info)
                        <option value="{{ $key }}">{{ $info['full'] }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">المديرية</span>
                <select id="edit-directorate-id" name="directorate_id" class="rounded border-outline-variant text-body-md">
                    <option value="">— اختر المديرية —</option>
                    @foreach ($directorates as $dir)
                        <option value="{{ $dir->id }}">{{ $dir->name }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">الجهة المستفيدة</span>
                <input id="edit-beneficiary" name="beneficiary" class="rounded border-outline-variant text-body-md" type="text"/>
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">المسؤول عن المشروع</span>
                <input id="edit-manager-name" name="manager_name" class="rounded border-outline-variant text-body-md" type="text"/>
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">تاريخ البداية</span>
                <input id="edit-start-date" name="start_date" class="rounded border-outline-variant text-body-md" type="date"/>
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">تاريخ النهاية</span>
                <input id="edit-end-date" name="end_date" class="rounded border-outline-variant text-body-md" type="date"/>
            </label>

            <label class="flex flex-col gap-gutter-xs md:col-span-2">
                <span class="font-label text-label-md">موقع الحفظ</span>
                <select id="edit-is-archived" name="is_archived" class="rounded border-outline-variant text-body-md">
                    <option value="0">المشاريع الحالية</option>
                    <option value="1">الأرشيف الموحد</option>
                </select>
            </label>

            <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-md border-t border-outline-variant">
                <button type="button" onclick="confirmDeleteProject()" class="btn-action btn-delete">
                    <span aria-hidden="true" class="material-symbols-outlined">delete</span>
                    <span>حذف المشروع</span>
                </button>

                <div class="flex items-center gap-gutter-sm">
                    <button class="px-gutter-md py-gutter-sm border border-outline-variant rounded font-label text-label-lg" onclick="closeProjectDetail()" type="button">إلغاء</button>
                    <button class="px-gutter-lg py-gutter-sm bg-primary text-on-primary rounded font-label text-label-lg hover:bg-primary-container" type="submit">حفظ التعديلات</button>
                </div>
            </div>
        </form>

        <form id="delete-project-form" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>

<!-- ===================================================== -->
<!-- Modal 3: إضافة ملف جديد لبنك البرامج (Google Drive)   -->
<!-- ===================================================== -->
<div class="{{ $openCreateDoc ? '' : 'hidden' }} fixed inset-0 z-50 bg-scrim/60 flex items-center justify-center p-gutter-md overflow-y-auto"
     id="doc-modal"
     onclick="if (event.target.id === 'doc-modal') closeDocModal()">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl w-full max-w-md flex flex-col overflow-hidden">
        <header class="px-gutter-lg py-gutter-md border-b border-outline-variant bg-surface-container-low flex items-center justify-between">
            <h2 class="font-headline text-headline-sm text-primary">إضافة ملف برنامج جديد</h2>
            <button class="p-1.5 rounded hover:bg-surface-container" onclick="closeDocModal()" type="button">
                <span aria-hidden="true" class="material-symbols-outlined">close</span>
            </button>
        </header>

        <form action="{{ route('program_documents.store') }}" method="POST" class="p-gutter-lg flex flex-col gap-gutter-md">
            @csrf

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">اسم الملف *</span>
                <input name="title" value="{{ old('title') }}" placeholder="مثال: الدليل الإرشادي للقيم المؤسسية" class="rounded border-outline-variant text-body-md" required type="text"/>
                @error('title', 'createDocument') <small class="text-body-sm text-error">{{ $message }}</small> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">التصنيف *</span>
                <select name="category" class="rounded border-outline-variant text-body-md" required>
                    @foreach ($docCategories as $key => $label)
                        <option value="{{ $key }}" @selected(old('category') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('category', 'createDocument') <small class="text-body-sm text-error">{{ $message }}</small> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">رابط Google Drive *</span>
                <input name="file_path" dir="ltr" value="{{ old('file_path') }}" placeholder="https://drive.google.com/file/d/..." class="rounded border-outline-variant text-body-md" required type="url"/>
                <small class="text-body-sm text-on-surface-variant">تأكد من ضبط الصلاحية على «أي شخص لديه الرابط» ليعمل التحميل المباشر.</small>
                @error('file_path', 'createDocument') <small class="text-body-sm text-error">{{ $message }}</small> @enderror
            </label>

            <div class="flex justify-end gap-gutter-sm pt-gutter-md border-t border-outline-variant">
                <button class="px-gutter-md py-gutter-sm border border-outline-variant rounded font-label text-label-md" onclick="closeDocModal()" type="button">إلغاء</button>
                <button class="px-gutter-lg py-gutter-sm bg-secondary text-on-secondary rounded font-label text-label-md hover:bg-on-secondary-container" type="submit">حفظ الملف</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('app-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('translate-x-full');
        backdrop.classList.toggle('hidden');
    }

    // التنقل بين التبويبات الثلاثة
    function switchTab(tabKey, btn) {
        ['current', 'archive', 'programs'].forEach((key) => {
            const section = document.getElementById(`tab-${key}`);
            if (!section) return;
            section.classList.toggle('hidden', key !== tabKey);
            section.classList.toggle('flex', key === tabKey);
        });

        document.querySelectorAll('.tab-btn').forEach((b) => {
            const active = b === btn;
            b.setAttribute('aria-selected', active ? 'true' : 'false');
            b.classList.toggle('border-secondary', active);
            b.classList.toggle('text-primary', active);
            b.classList.toggle('bg-surface-container-lowest', active);
            b.classList.toggle('rounded-t', active);
            b.classList.toggle('border-transparent', !active);
            b.classList.toggle('text-on-surface-variant', !active);
        });
    }

    // مودال إضافة مشروع
    function openProjectModal() {
        document.getElementById('project-modal')?.classList.remove('hidden');
    }
    function closeProjectModal() {
        document.getElementById('project-modal')?.classList.add('hidden');
    }

    // مودال تفاصيل وتعديل مشروع
    function openProjectDetail(btn) {
        document.getElementById('edit-project-form').action   = btn.dataset.updateUrl;
        document.getElementById('delete-project-form').action = btn.dataset.deleteUrl;

        document.getElementById('edit-title').value          = btn.dataset.title || '';
        document.getElementById('edit-description').value    = btn.dataset.description || '';
        document.getElementById('edit-category').value       = btn.dataset.category || 'proposed';
        document.getElementById('edit-directorate-id').value = btn.dataset.directorateId || '';
        document.getElementById('edit-beneficiary').value    = btn.dataset.beneficiary || '';
        document.getElementById('edit-manager-name').value   = btn.dataset.managerName || '';
        document.getElementById('edit-start-date').value     = btn.dataset.startDate || '';
        document.getElementById('edit-end-date').value       = btn.dataset.endDate || '';
        document.getElementById('edit-is-archived').value    = btn.dataset.isArchived || '0';

        document.getElementById('project-detail-modal').classList.remove('hidden');
    }
    function closeProjectDetail() {
        document.getElementById('project-detail-modal')?.classList.add('hidden');
    }
    function confirmDeleteProject() {
        if (confirm('هل أنت متأكد من حذف هذا المشروع نهائياً؟')) {
            document.getElementById('delete-project-form').submit();
        }
    }

    // مودال إضافة ملف برنامج
    function openDocModal() {
        document.getElementById('doc-modal')?.classList.remove('hidden');
    }
    function closeDocModal() {
        document.getElementById('doc-modal')?.classList.add('hidden');
    }

    // التعديل المباشر لملفات بنك البرامج
    function enableDocEdit(id) {
        document.querySelectorAll('.doc-row.is-editing').forEach((r) => cancelDocEdit(r.dataset.id));
        const row = document.querySelector(`.doc-row[data-id="${id}"]`);
        if (!row) return;
        row.classList.add('is-editing');
        row.querySelectorAll('.doc-view').forEach((el) => el.classList.add('hidden'));
        row.querySelectorAll('.doc-edit').forEach((el) => el.classList.remove('hidden'));
    }

    function cancelDocEdit(id) {
        const row = document.querySelector(`.doc-row[data-id="${id}"]`);
        if (!row) return;
        row.querySelectorAll('.inline-input').forEach((input) => {
            input.value = input.dataset.original ?? '';
        });
        row.classList.remove('is-editing');
        row.querySelectorAll('.doc-edit').forEach((el) => el.classList.add('hidden'));
        row.querySelectorAll('.doc-view').forEach((el) => el.classList.remove('hidden'));
    }

    // بحث المشاريع الحالية
    function filterCurrentProjects() {
        const query = (document.getElementById('global-bank-search')?.value || '').trim().toLowerCase();
        const cards = Array.from(document.querySelectorAll('.current-project-card'));
        let visible = 0;

        cards.forEach((card) => {
            const match = !query || card.textContent.toLowerCase().includes(query);
            card.style.display = match ? '' : 'none';
            if (match) visible++;
        });

        const emptyMsg = document.getElementById('current-empty-search');
        if (emptyMsg && cards.length > 0) {
            emptyMsg.classList.toggle('hidden', visible > 0);
        }
    }

    // فلترة الأرشيف الموحد
    function filterArchiveRows() {
        const query = (document.getElementById('archive-search')?.value || '').trim().toLowerCase();
        const cat   = document.getElementById('archive-cat')?.value || '';
        const month = document.getElementById('archive-month')?.value || '';
        const rows  = Array.from(document.querySelectorAll('.archive-row'));
        let visible = 0;

        rows.forEach((row) => {
            const matchText  = !query || row.textContent.toLowerCase().includes(query);
            const matchCat   = !cat || row.dataset.category === cat;
            const matchMonth = !month || row.dataset.month === month;
            const show = matchText && matchCat && matchMonth;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        const emptyMsg = document.getElementById('archive-empty-filter');
        if (emptyMsg && rows.length > 0) {
            emptyMsg.classList.toggle('hidden', visible > 0);
        }
    }

    // فلترة بنك البرامج
    function filterDocs() {
        const query = (document.getElementById('doc-search')?.value || '').trim().toLowerCase();
        const cat   = document.getElementById('doc-cat')?.value || '';
        const rows  = Array.from(document.querySelectorAll('.doc-row'));
        let visible = 0;

        rows.forEach((row) => {
            const matchText = !query || row.textContent.toLowerCase().includes(query);
            const matchCat  = !cat || row.dataset.category === cat;
            const show = matchText && matchCat;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        const emptyMsg = document.getElementById('doc-empty-filter');
        if (emptyMsg && rows.length > 0) {
            emptyMsg.classList.toggle('hidden', visible > 0);
        }
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeProjectModal();
            closeProjectDetail();
            closeDocModal();
        }
    });
</script>
</body>
</html>
