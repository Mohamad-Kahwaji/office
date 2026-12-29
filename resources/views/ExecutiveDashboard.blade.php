<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>لوحة التحكم الرئيسية — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="{{ asset('css/ExecutiveDashboard.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/theme-moad-tw.css') }}" rel="stylesheet"/>
</head>
<body class="bg-surface text-on-surface font-body" style="min-height: 100vh;">

@php
    $authUser = auth('superAdmin')->user()
        ?? auth('admin')->user()
        ?? auth('user')->user();

    $roleLabel = match (true) {
        auth('superAdmin')->check() => 'مدير النظام',
        auth('admin')->check()      => 'مشرف',
        default                     => 'مستخدم',
    };

    $stats ??= [];
    $directorateProgress ??= [];
    $taskChart ??= [
        'total' => 0, 'completed' => 0, 'pending' => 0, 'overdue' => 0,
        'circumference' => 289.03,
        'completed_dash' => '0 289.03',
        'pending_dash' => '0 289.03', 'pending_offset' => 0,
        'overdue_dash' => '0 289.03', 'overdue_offset' => 0,
    ];
    $recentActivities ??= [];
    $upcomingDeadlines ??= [];
    $recentNotifications ??= collect();
    $unreadNotificationsCount ??= 0;
@endphp

<div class="flex flex-col lg:flex-row" style="min-height: 100vh;">
    @include('partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-30 h-16 bg-surface-container-lowest border-b border-outline-variant px-gutter-md lg:px-gutter-lg flex items-center justify-between gap-gutter-md">
            <div class="flex items-center gap-gutter-md flex-1">
                <button aria-label="فتح القائمة الجانبية" class="lg:hidden p-2 rounded border border-outline-variant text-on-surface hover:bg-surface-container-low" onclick="toggleSidebar()" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined">menu</span>
                </button>
                <form action="{{ url()->current() }}" method="GET" class="relative w-full max-w-md">
                    <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">search</span>
                    <input name="q" value="{{ $search ?? request('q') }}" class="w-full pr-10 pl-3 py-2 bg-surface-container-low border border-outline-variant rounded text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:border-secondary focus:ring-1 focus:ring-secondary" placeholder="بحث شامل في الكفاءات، المشاريع، التقارير، والمهام..." type="search"/>
                </form>
            </div>

            <div class="flex items-center gap-gutter-md">
                <div class="relative">
                    <button aria-label="مركز الإشعارات" class="relative p-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors duration-state-change" onclick="toggleNotifications()" type="button">
                        <span aria-hidden="true" class="material-symbols-outlined">notifications</span>
                        @if ($unreadNotificationsCount > 0)
                            <span class="absolute -top-1 -left-1 min-w-4 h-4 px-1 rounded-full bg-error text-on-error text-[10px] flex items-center justify-center tabular-nums">{{ $unreadNotificationsCount }}</span>
                        @endif
                    </button>
                    <div class="hidden absolute left-0 mt-2 w-80 bg-surface-container-lowest border border-outline-variant rounded-lg shadow-sm z-40 overflow-hidden" id="notif-dropdown">
                        <div class="px-gutter-md py-gutter-sm bg-surface-container-low border-b border-outline-variant flex items-center justify-between">
                            <span class="font-label text-label-lg text-primary">مركز الإشعارات</span>
                            <span class="font-label text-label-sm text-secondary">{{ $unreadNotificationsCount }} غير مقروءة</span>
                        </div>
                        @forelse ($recentNotifications as $notif)
                            <div class="px-gutter-md py-gutter-sm border-b border-outline-variant last:border-b-0">
                                <p class="text-body-sm text-on-surface">{{ $notif['title'] }}</p>
                                @if (!empty($notif['time']))
                                    <span class="text-label-sm text-on-surface-variant">{{ $notif['time'] }}</span>
                                @endif
                            </div>
                        @empty
                            <p class="p-gutter-md text-body-sm text-on-surface-variant">لا توجد إشعارات</p>
                        @endforelse
                    </div>
                </div>

                <div class="h-8 w-px bg-outline-variant hidden sm:block"></div>

                <a href="{{ route('profile.edit') }}"
                   class="inline-flex items-center gap-gutter-sm px-gutter-sm py-gutter-xs rounded border border-outline-variant bg-surface-container-lowest hover:bg-surface-container-low hover:border-secondary transition-colors cursor-pointer"
                   title="عرض وتعديل الملف الشخصي">
                    <div class="flex flex-col text-right">
                        <span class="font-label text-label-md text-on-surface leading-tight">{{ $authUser?->name ?? 'المستخدم' }}</span>
                        <span class="font-label text-label-sm text-secondary leading-tight">{{ $roleLabel }}</span>
                    </div>
                    <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant text-headline-sm">person</span>
                </a>

                <form action="{{ route('logout') }}" method="POST" class="inline-flex">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded border border-outline-variant text-on-surface-variant hover:bg-error-container hover:text-on-error-container hover:border-error transition-colors duration-state-change font-label text-label-md cursor-pointer"
                            title="تسجيل الخروج">
                        <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">logout</span>
                        <span class="hidden md:inline">تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-gutter-md lg:p-gutter-lg pb-24 max-w-[1440px] w-full mx-auto flex flex-col gap-gutter-lg">
            <section class="flex flex-col xl:flex-row xl:items-center justify-between gap-gutter-md">
                <div>
                    <h1 class="font-headline text-headline-lg text-primary">لوحة التحكم التنفيذية</h1>
                    <p class="font-body text-body-md text-on-surface-variant">نظرة شاملة على مؤشرات الثقافة المؤسسية، الكفاءات، المشاريع، التقارير، وسير العمل اليومي.</p>
                </div>

                <div class="flex flex-wrap items-center gap-gutter-sm">
                    @can('talent.create')
                        <a class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm bg-secondary text-on-secondary rounded font-label text-label-md hover:bg-on-secondary-container transition-colors duration-state-change" href="{{ route('talent.create') }}">
                            <span aria-hidden="true" class="material-symbols-outlined text-title-md">person_add</span>
                            <span>إضافة كفاءة جديدة</span>
                        </a>
                    @endcan

                    @can('projects.create')
                        <a class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm bg-primary text-on-primary rounded font-label text-label-md hover:bg-primary-container transition-colors duration-state-change" href="{{ route('projects.index') }}">
                            <span aria-hidden="true" class="material-symbols-outlined text-title-md">add_business</span>
                            <span>إضافة مشروع</span>
                        </a>
                    @endcan

                    @can('reports.create')
                        <a class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm bg-surface-container-lowest border border-outline-variant text-primary rounded font-label text-label-md hover:bg-surface-container-low transition-colors duration-state-change" href="{{ route('reports.index') }}">
                            <span aria-hidden="true" class="material-symbols-outlined text-title-md">post_add</span>
                            <span>إنشاء تقرير</span>
                        </a>
                    @endcan

                    @can('attachments.create')
                        <a class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm bg-surface-container-lowest border border-outline-variant text-primary rounded font-label text-label-md hover:bg-surface-container-low transition-colors duration-state-change" href="{{ route('attachments.index') }}">
                            <span aria-hidden="true" class="material-symbols-outlined text-title-md">cloud_upload</span>
                            <span>رفع ملف إعلامي</span>
                        </a>
                    @endcan

                    @if (auth('superAdmin')->check())
                        <a class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm bg-surface-container-lowest border border-outline-variant text-primary rounded font-label text-label-md hover:bg-surface-container-low transition-colors duration-state-change" href="{{ route('tasks.index') }}">
                            <span aria-hidden="true" class="material-symbols-outlined text-title-md">add_task</span>
                            <span>إنشاء مهمة</span>
                        </a>
                    @endif
                </div>
            </section>

            <section aria-label="المؤشرات الرئيسية" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-gutter-md items-stretch">
                <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-md text-on-surface-variant">إجمالي الكفاءات المسجلة</span>
                        <span class="w-8 h-8 rounded bg-tertiary-container text-on-tertiary-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">groups</span></span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['talents_total'] ?? 0 }}</span>
                        <span class="font-label text-label-sm text-on-success-container bg-success-container px-2 py-0.5 rounded-full">{{ $stats['talents_growth'] ?? '—' }}</span>
                    </div>
                </article>

                <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-md text-on-surface-variant">إجمالي المشاريع الحالية</span>
                        <span class="w-8 h-8 rounded bg-secondary-container text-on-secondary-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">folder_open</span></span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['projects_total'] ?? 0 }}</span>
                        <span class="font-label text-label-sm text-on-surface-variant">{{ $stats['directorates_count'] ?? 0 }} مديريات</span>
                    </div>
                </article>

                <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-md text-on-surface-variant">المشاريع النشطة</span>
                        <span class="w-8 h-8 rounded bg-success-container text-on-success-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">rocket_launch</span></span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['projects_active'] ?? 0 }}</span>
                        <span class="font-label text-label-sm text-secondary">{{ $stats['projects_active'] ?? 0 }} نشط</span>
                    </div>
                </article>

                <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-md text-on-surface-variant">المشاريع المؤرشفة</span>
                        <span class="w-8 h-8 rounded bg-surface-container text-on-surface-variant flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">inventory_2</span></span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['projects_archived'] ?? 0 }}</span>
                        <span class="font-label text-label-sm text-on-surface-variant">مكتملة/مؤجلة</span>
                    </div>
                </article>

                <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-md text-on-surface-variant">التقارير الأسبوعية والشهرية</span>
                        <span class="w-8 h-8 rounded bg-tertiary-container text-on-tertiary-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">description</span></span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['reports_total'] ?? 0 }}</span>
                        <span class="font-label text-label-sm text-on-success-container bg-success-container px-2 py-0.5 rounded-full">معتمد {{ $stats['reports_approved'] ?? 0 }}</span>
                    </div>
                </article>

                <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-md text-on-surface-variant">إجمالي الملفات الإعلامية</span>
                        <span class="w-8 h-8 rounded bg-secondary-container text-on-secondary-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">photo_library</span></span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['attachments_total'] ?? 0 }}</span>
                        <span class="font-label text-label-sm text-on-surface-variant">صورة وفيديو</span>
                    </div>
                </article>

                <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-md text-on-surface-variant">المهام المسندة</span>
                        <span class="w-8 h-8 rounded bg-tertiary-container text-on-tertiary-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">assignment</span></span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['tasks_total'] ?? 0 }}</span>
                        <span class="font-label text-label-sm text-on-surface-variant">الدورة الحالية</span>
                    </div>
                </article>

                <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-md text-on-surface-variant">المهام المكتملة</span>
                        <span class="w-8 h-8 rounded bg-success-container text-on-success-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">check_circle</span></span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['tasks_completed'] ?? 0 }}</span>
                        <span class="font-label text-label-sm text-on-success-container bg-success-container px-2 py-0.5 rounded-full">{{ $stats['tasks_completion_rate'] ?? '0% إنجاز' }}</span>
                    </div>
                </article>

                <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-md text-on-surface-variant">المهام قيد الانتظار</span>
                        <span class="w-8 h-8 rounded bg-warning-container text-on-warning-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">hourglass_top</span></span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['tasks_pending'] ?? 0 }}</span>
                        <span class="font-label text-label-sm text-on-warning-container">قيد المراجعة</span>
                    </div>
                </article>

                <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-md text-on-surface-variant">المهام المتأخرة</span>
                        <span class="w-8 h-8 rounded bg-error-container text-on-error-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">warning</span></span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <span class="font-headline text-headline-lg text-error tabular-nums">{{ $stats['tasks_overdue'] ?? 0 }}</span>
                        <span class="font-label text-label-sm text-on-error-container bg-error-container px-2 py-0.5 rounded-full">يتطلب متابعة</span>
                    </div>
                </article>
            </section>

            <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-stretch">
                <article class="lg:col-span-7 bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                    <header class="flex items-center justify-between">
                        <div>
                            <h2 class="font-headline text-headline-sm text-primary">نسب إنجاز المشاريع حسب المديريات</h2>
                            <p class="font-body text-body-sm text-on-surface-variant">متابعة التوسع المؤسسي ومستوى التقدم الفعلي للمبادرات</p>
                        </div>
                        <a class="font-label text-label-md text-secondary hover:underline" href="{{ route('projects.index') }}">عرض كافة المشاريع</a>
                    </header>

                    <div class="flex flex-col gap-gutter-md">
                        @foreach ($directorateProgress as $row)
                            @php $pct = min(100, max(0, (int) ($row['progress'] ?? 0))); @endphp
                            <div class="flex flex-col gap-gutter-xs">
                                <div class="flex items-center justify-between">
                                    <span class="font-label text-label-lg text-on-surface">{{ $row['name'] }}</span>
                                    <span class="font-mono text-mono-sm text-primary tabular-nums">{{ $pct }}%</span>
                                </div>
                                <div class="w-full h-2.5 bg-surface-container rounded-full overflow-hidden">
                                    <div class="h-full {{ $row['color'] ?? 'bg-secondary' }} rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </article>

                <article class="lg:col-span-5 bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-md">
                    <header class="flex items-center justify-between">
                        <div>
                            <h2 class="font-headline text-headline-sm text-primary">توزيع المهام حسب الحالة</h2>
                            <p class="font-body text-body-sm text-on-surface-variant">إجمالي {{ $taskChart['total'] }} مهمة مسجلة</p>
                        </div>
                        <a class="font-label text-label-md text-secondary hover:underline" href="{{ route('tasks.index') }}">إدارة المهام</a>
                    </header>

                    <div class="flex flex-col sm:flex-row items-center gap-gutter-lg">
                        <svg aria-label="رسم بياني لتوزيع المهام" class="w-36 h-36 shrink-0" role="img" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" fill="none" r="46" stroke="#EFF1F4" stroke-width="14"></circle>
                            <circle cx="60" cy="60" fill="none" r="46" stroke="#15633B" stroke-dasharray="{{ $taskChart['completed_dash'] }}" stroke-dashoffset="0" stroke-width="14" transform="rotate(-90 60 60)"></circle>
                            <circle cx="60" cy="60" fill="none" r="46" stroke="#92400E" stroke-dasharray="{{ $taskChart['pending_dash'] }}" stroke-dashoffset="{{ $taskChart['pending_offset'] }}" stroke-width="14" transform="rotate(-90 60 60)"></circle>
                            <circle cx="60" cy="60" fill="none" r="46" stroke="#BA1A1A" stroke-dasharray="{{ $taskChart['overdue_dash'] }}" stroke-dashoffset="{{ $taskChart['overdue_offset'] }}" stroke-width="14" transform="rotate(-90 60 60)"></circle>
                            <text class="fill-primary font-headline text-headline-md" font-weight="700" text-anchor="middle" x="60" y="57">{{ $taskChart['completed'] }}</text>
                            <text class="fill-on-surface-variant font-label text-label-sm" text-anchor="middle" x="60" y="74">مكتملة</text>
                        </svg>

                        <div class="flex-1 flex flex-col gap-gutter-sm w-full">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-gutter-xs"><span class="w-3 h-3 rounded-full bg-success"></span><span class="font-body text-body-sm text-on-surface">معتمدة ومكتملة</span></div>
                                <span class="font-mono text-mono-sm font-semibold text-on-surface tabular-nums">{{ $taskChart['completed'] }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-gutter-xs"><span class="w-3 h-3 rounded-full bg-warning"></span><span class="font-body text-body-sm text-on-surface">قيد الانتظار والمراجعة</span></div>
                                <span class="font-mono text-mono-sm font-semibold text-on-surface tabular-nums">{{ $taskChart['pending'] }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-gutter-xs"><span class="w-3 h-3 rounded-full bg-error"></span><span class="font-body text-body-sm text-on-surface">متأخرة عن الموعد</span></div>
                                <span class="font-mono text-mono-sm font-semibold text-error tabular-nums">{{ $taskChart['overdue'] }}</span>
                            </div>
                        </div>
                    </div>
                </article>
            </section>

            <section class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-md items-stretch">
                <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                    <header class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
                        <h2 class="font-headline text-headline-sm text-primary">النشاطات الأخيرة</h2>
                        <span aria-hidden="true" class="material-symbols-outlined text-secondary">history</span>
                    </header>
                    <ul class="flex flex-col gap-gutter-md">
                        @forelse ($recentActivities as $act)
                            <li class="flex items-center justify-between gap-2 text-body-sm">
                                <span class="text-on-surface">{{ $act['title'] }}</span>
                                <span class="text-label-sm text-on-surface-variant shrink-0">{{ $act['time'] }}</span>
                            </li>
                        @empty
                            <li class="text-body-sm text-on-surface-variant">لا توجد بيانات</li>
                        @endforelse
                    </ul>
                </article>

                <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                    <header class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
                        <h2 class="font-headline text-headline-sm text-primary">المواعيد النهائية القادمة</h2>
                        <span aria-hidden="true" class="material-symbols-outlined text-warning">event_upcoming</span>
                    </header>
                    <ul class="flex flex-col gap-gutter-sm">
                        @forelse ($upcomingDeadlines as $dl)
                            <li class="flex items-center justify-between gap-2 text-body-sm">
                                <span class="text-on-surface">{{ $dl['title'] }}</span>
                                <span class="font-mono text-label-sm text-warning shrink-0">{{ $dl['date'] }}</span>
                            </li>
                        @empty
                            <li class="text-body-sm text-on-surface-variant">لا توجد بيانات</li>
                        @endforelse
                    </ul>
                </article>

                <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                    <header class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
                        <h2 class="font-headline text-headline-sm text-primary">الإشعارات الحديثة</h2>
                        <span aria-hidden="true" class="material-symbols-outlined text-primary">notifications_active</span>
                    </header>
                    <ul class="flex flex-col gap-gutter-sm">
                        @forelse ($recentNotifications as $notif)
                            <li class="flex items-center justify-between gap-2 text-body-sm">
                                <span class="text-on-surface">{{ $notif['title'] }}</span>
                                <span class="text-label-sm text-on-surface-variant shrink-0">{{ $notif['time'] }}</span>
                            </li>
                        @empty
                            <li class="text-body-sm text-on-surface-variant">لا توجد بيانات</li>
                        @endforelse
                    </ul>
                </article>
            </section>
        </main>
    </div>
</div>

<script>
    function toggleNotifications() {
        document.getElementById('notif-dropdown')?.classList.toggle('hidden');
    }

    document.addEventListener('click', (e) => {
        const dropdown = document.getElementById('notif-dropdown');
        if (!dropdown || dropdown.classList.contains('hidden')) return;
        if (!e.target.closest('#notif-dropdown') && !e.target.closest('[onclick="toggleNotifications()"]')) {
            dropdown.classList.add('hidden');
        }
    });
</script>
</body>
</html>
