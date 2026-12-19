    <!DOCTYPE html>

    <html dir="rtl" lang="ar"><head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>لوحة التحكم الرئيسية — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="{{ asset('css/ExecutiveDashboard.css')}}" rel="stylesheet"/></head>
    <body class="bg-surface text-on-surface font-body min-h-[1024px]" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <div class="min-h-[1024px] flex flex-col lg:flex-row" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <!-- Mobile Sidebar Backdrop -->
    <div class="fixed inset-0 bg-scrim/50 z-40 hidden lg:hidden" id="sidebar-backdrop" onclick="toggleSidebar()"></div>
    <!-- Permanent Right-Side Navigation Sidebar -->
    <aside class="fixed lg:static inset-y-0 right-0 z-50 w-64 shrink-0 bg-primary text-on-primary min-h-[1024px] flex flex-col justify-between transition-transform duration-surface-enter translate-x-full lg:translate-x-0" data-stitch-vh="min-h-[1024px]===min-h-screen" id="app-sidebar">
    <div class="flex flex-col">
    <!-- Platform Brand -->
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
    <!-- Organizational Scope Pill -->
    <div class="px-gutter-md py-gutter-sm border-b border-primary-container bg-primary-container/50">
    <div class="flex items-center justify-between text-on-primary-container">
    <span class="font-label text-label-sm" data-design-text-token="label-sm">النطاق: إدارة الثقافة المؤسسية</span>
    <span aria-hidden="true" class="material-symbols-outlined text-label-lg">corporate_fare</span>
    </div>
    </div>
    <!-- 10 Navigation Items -->
    <nav aria-label="القائمة الرئيسية" class="p-gutter-sm flex flex-col gap-gutter-xs">
    <a aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-secondary text-on-secondary font-label text-label-lg" href="../executive-dashboard/ExecutiveDashboard.html">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">dashboard</span>
    <span data-design-text-token="label-lg">لوحة التحكم الرئيسية</span>
    </a>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="../talent-bank/TalentBank.html">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">groups</span>
    <span data-design-text-token="label-lg">بنك الكفاءات</span>
    </a>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="../projects-programs-bank/ProjectsProgramsBank.html">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">folder_managed</span>
    <span data-design-text-token="label-lg">بنك المشاريع والبرامج</span>
    </a>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="#work-reports" onclick="showModuleNotice('تقارير العمل')">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">assessment</span>
    <span data-design-text-token="label-lg">تقارير العمل</span>
    </a>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="#media-studio" onclick="showModuleNotice('الاستوديو الإعلامي')">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">perm_media</span>
    <span data-design-text-token="label-lg">الاستوديو الإعلامي</span>
    </a>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="../task-management/TaskManagement.html">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">task_alt</span>
    <span data-design-text-token="label-lg">إدارة المهام</span>
    </a>
    <div class="my-gutter-xs border-t border-primary-container"></div>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="#user-management" onclick="showModuleNotice('إدارة المستخدمين')">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">manage_accounts</span>
    <span data-design-text-token="label-lg">إدارة المستخدمين</span>
    </a>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="#roles-permissions" onclick="showModuleNotice('الأدوار والصلاحيات')">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">admin_panel_settings</span>
    <span data-design-text-token="label-lg">الأدوار والصلاحيات</span>
    </a>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="#activity-log" onclick="showModuleNotice('سجل النشاطات')">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">history</span>
    <span data-design-text-token="label-lg">سجل النشاطات</span>
    </a>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="#institutional-settings" onclick="showModuleNotice('إعدادات المؤسسة')">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">settings</span>
    <span data-design-text-token="label-lg">إعدادات المؤسسة</span>
    </a>
    </nav>
    </div>
    <!-- Sidebar Footer -->
    <div class="p-gutter-md border-t border-primary-container">
    <div class="flex items-center justify-between text-on-primary-container">
    <span class="font-mono text-label-sm" data-design-text-token="label-sm">v2.4 • Enterprise</span>
    <span class="font-label text-label-sm" data-design-text-token="label-sm">بنية موحدة قابلة للتوسع</span>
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
    <!-- Global Search -->
    <div class="relative w-full max-w-md">
    <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">search</span>
    <input class="w-full pr-10 pl-3 py-2 bg-surface-container-low border border-outline-variant rounded text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:border-secondary focus:ring-1 focus:ring-secondary" placeholder="بحث شامل في الكفاءات، المشاريع، التقارير، والمهام..." type="search"/>
    </div>
    </div>
    <!-- Header Actions: Notification Center, User Profile, Role, Logout -->
    <div class="flex items-center gap-gutter-md">
    <!-- Notification Center -->
    <div class="relative">
    <button aria-label="مركز الإشعارات" class="relative p-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors duration-state-change" onclick="toggleNotifications()" type="button">
    <span aria-hidden="true" class="material-symbols-outlined">notifications</span>

    </button>
    <!-- Notifications Dropdown -->
    <div class="hidden absolute left-0 mt-2 w-80 bg-surface-container-lowest border border-outline-variant rounded-lg shadow-sm z-40 overflow-hidden" id="notif-dropdown">
    <div class="px-gutter-md py-gutter-sm bg-surface-container-low border-b border-outline-variant flex items-center justify-between">
    <span class="font-label text-label-lg text-primary" data-design-text-token="label-lg">مركز الإشعارات</span>
    <span class="font-label text-label-sm text-secondary" data-design-text-token="label-sm">4 غير مقروءة</span>
    </div>

    <p class="p-gutter-md text-body-sm text-on-surface-variant">لا توجد إشعارات</p></div>
    </div>
    <div class="h-8 w-px bg-outline-variant hidden sm:block"></div>
    <!-- Current User Profile & Role -->
    @php
    $authUser = auth('super_admin')->user()
        ?? auth('admin')->user()
        ?? auth('user')->user();

    $roleLabel = match (true) {
        auth('super_admin')->check() => 'مدير النظام',
        auth('admin')->check()       => 'مشرف',
        default                      => 'مستخدم',
    };
@endphp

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
    <!-- Logout Button -->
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
    <main class="flex-1 p-gutter-md lg:p-gutter-lg pb-24 max-w-[1440px] w-full mx-auto flex flex-col gap-gutter-lg">
    <!-- Page Title & Quick Actions Bar -->
    <section class="flex flex-col xl:flex-row xl:items-center justify-between gap-gutter-md">
    <div>
    <h1 class="font-headline text-headline-lg text-primary" data-design-text-token="headline-lg">لوحة التحكم التنفيذية</h1>
    <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">نظرة شاملة على مؤشرات الثقافة المؤسسية، الكفاءات، المشاريع، التقارير، وسير العمل اليومي.</p>
    </div>
    <!-- 5 Quick Action Buttons -->
    <div class="flex flex-wrap items-center gap-gutter-sm">
    <a class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm bg-secondary text-on-secondary rounded font-label text-label-md hover:bg-on-secondary-container transition-colors duration-state-change" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" href="../talent-bank/TalentBank.html">
    <span aria-hidden="true" class="material-symbols-outlined text-title-md">person_add</span>
    <span data-design-text-token="label-md">إضافة كفاءة جديدة</span>
    </a>
    <a class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm bg-primary text-on-primary rounded font-label text-label-md hover:bg-primary-container transition-colors duration-state-change" href="../projects-programs-bank/ProjectsProgramsBank.html">
    <span aria-hidden="true" class="material-symbols-outlined text-title-md">add_business</span>
    <span data-design-text-token="label-md">إضافة مشروع</span>
    </a>
    <button class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm bg-surface-container-lowest border border-outline-variant text-primary rounded font-label text-label-md hover:bg-surface-container-low transition-colors duration-state-change" onclick="showModuleNotice('إنشاء تقرير')" type="button">
    <span aria-hidden="true" class="material-symbols-outlined text-title-md">post_add</span>
    <span data-design-text-token="label-md">إنشاء تقرير</span>
    </button>
    <button class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm bg-surface-container-lowest border border-outline-variant text-primary rounded font-label text-label-md hover:bg-surface-container-low transition-colors duration-state-change" onclick="showModuleNotice('رفع ملف إعلامي')" type="button">
    <span aria-hidden="true" class="material-symbols-outlined text-title-md">cloud_upload</span>
    <span data-design-text-token="label-md">رفع ملف إعلامي</span>
    </button>
    <a class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm bg-surface-container-lowest border border-outline-variant text-primary rounded font-label text-label-md hover:bg-surface-container-low transition-colors duration-state-change" href="../task-management/TaskManagement.html">
    <span aria-hidden="true" class="material-symbols-outlined text-title-md">add_task</span>
    <span data-design-text-token="label-md">إنشاء مهمة</span>
    </a>
    </div>
    </section>
    <!-- Executive KPIs Grid (All 10 Metrics) -->
    <section aria-label="المؤشرات الرئيسية" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-gutter-md items-stretch">
    <!-- 1. Total Registered Candidates -->
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">إجمالي الكفاءات المسجلة</span>
    <span class="w-8 h-8 rounded bg-tertiary-container text-on-tertiary-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">groups</span></span>
    </div>
    <div class="flex items-baseline justify-between">
    <span class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">—</span>
    <span class="font-label text-label-sm text-on-success-container bg-success-container px-2 py-0.5 rounded-full" data-design-text-token="label-sm">—</span>
    </div>
    </article>
    <!-- 2. Total Current Projects -->
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">إجمالي المشاريع الحالية</span>
    <span class="w-8 h-8 rounded bg-secondary-container text-on-secondary-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">folder_open</span></span>
    </div>
    <div class="flex items-baseline justify-between">
    <span class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">—</span>
    <span class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">0 مديريات</span>
    </div>
    </article>
    <!-- 3. Active Projects -->
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">المشاريع النشطة</span>
    <span class="w-8 h-8 rounded bg-success-container text-on-success-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">rocket_launch</span></span>
    </div>
    <div class="flex items-baseline justify-between">
    <span class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">—</span>
    <span class="font-label text-label-sm text-secondary" data-design-text-token="label-sm">— نشط</span>
    </div>
    </article>
    <!-- 4. Total Archived Projects -->
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">المشاريع المؤرشفة</span>
    <span class="w-8 h-8 rounded bg-surface-container text-on-surface-variant flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">inventory_2</span></span>
    </div>
    <div class="flex items-baseline justify-between">
    <span class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">—</span>
    <span class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">مكتملة/مؤجلة</span>
    </div>
    </article>
    <!-- 5. Total Weekly & Monthly Reports -->
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">التقارير الأسبوعية والشهرية</span>
    <span class="w-8 h-8 rounded bg-tertiary-container text-on-tertiary-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">description</span></span>
    </div>
    <div class="flex items-baseline justify-between">
    <span class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">—</span>
    <span class="font-label text-label-sm text-on-success-container bg-success-container px-2 py-0.5 rounded-full" data-design-text-token="label-sm">معتمد —</span>
    </div>
    </article>
    <!-- 6. Total Media Files -->
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">إجمالي الملفات الإعلامية</span>
    <span class="w-8 h-8 rounded bg-secondary-container text-on-secondary-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">photo_library</span></span>
    </div>
    <div class="flex items-baseline justify-between">
    <span class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">—</span>
    <span class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">صورة وفيديو</span>
    </div>
    </article>
    <!-- 7. Tasks Assigned -->
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">المهام المسندة</span>
    <span class="w-8 h-8 rounded bg-tertiary-container text-on-tertiary-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">assignment</span></span>
    </div>
    <div class="flex items-baseline justify-between">
    <span class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">—</span>
    <span class="font-label text-label-sm text-on-surface-variant" data-design-text-token="label-sm">الدورة الحالية</span>
    </div>
    </article>
    <!-- 8. Tasks Completed -->
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">المهام المكتملة</span>
    <span class="w-8 h-8 rounded bg-success-container text-on-success-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">check_circle</span></span>
    </div>
    <div class="flex items-baseline justify-between">
    <span class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">—</span>
    <span class="font-label text-label-sm text-on-success-container bg-success-container px-2 py-0.5 rounded-full" data-design-text-token="label-sm">— إنجاز</span>
    </div>
    </article>
    <!-- 9. Tasks Pending -->
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">المهام قيد الانتظار</span>
    <span class="w-8 h-8 rounded bg-warning-container text-on-warning-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">hourglass_top</span></span>
    </div>
    <div class="flex items-baseline justify-between">
    <span class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">—</span>
    <span class="font-label text-label-sm text-on-warning-container" data-design-text-token="label-sm">قيد المراجعة</span>
    </div>
    </article>
    <!-- 10. Overdue Tasks -->
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">المهام المتأخرة</span>
    <span class="w-8 h-8 rounded bg-error-container text-on-error-container flex items-center justify-center"><span aria-hidden="true" class="material-symbols-outlined text-title-md">warning</span></span>
    </div>
    <div class="flex items-baseline justify-between">
    <span class="font-headline text-headline-lg text-error tabular-nums" data-design-text-token="headline-lg">—</span>
    <span class="font-label text-label-sm text-on-error-container bg-error-container px-2 py-0.5 rounded-full" data-design-text-token="label-sm">يتطلب متابعة</span>
    </div>
    </article>
    </section>
    <!-- Charts & Analytical Overview Row -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-stretch">
    <!-- Projects Progress by Directorate -->
    <article class="lg:col-span-7 bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
    <header class="flex items-center justify-between">
    <div>
    <h2 class="font-headline text-headline-sm text-primary" data-design-text-token="headline-sm">نسب إنجاز المشاريع حسب المديريات</h2>
    <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">متابعة التوسع المؤسسي ومستوى التقدم الفعلي للمبادرات</p>
    </div>
    <a class="font-label text-label-md text-secondary hover:underline" href="../projects-programs-bank/ProjectsProgramsBank.html">عرض كافة المشاريع</a>
    </header>
    <div class="flex flex-col gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">إدارة الثقافة المؤسسية</span>
    <span class="font-mono text-mono-sm text-primary tabular-nums" data-design-text-token="mono-sm">—</span>
    </div>
    <div class="w-full h-2.5 bg-surface-container rounded-full overflow-hidden">
    <div class="h-full bg-secondary rounded-full" style="width: 0%"></div>
    </div>
    </div>
    <div class="flex flex-col gap-gutter-xs">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">مديرية الموارد البشرية والتطوير</span>
    <span class="font-mono text-mono-sm text-primary tabular-nums" data-design-text-token="mono-sm">—</span>
    </div>
    <div class="w-full h-2.5 bg-surface-container rounded-full overflow-hidden">
    <div class="h-full bg-primary-container rounded-full" style="width: 0%"></div>
    </div>
    </div>
    <div class="flex flex-col gap-gutter-xs">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">مديرية الاتصال المؤسسي والإعلام</span>
    <span class="font-mono text-mono-sm text-primary tabular-nums" data-design-text-token="mono-sm">—</span>
    </div>
    <div class="w-full h-2.5 bg-surface-container rounded-full overflow-hidden">
    <div class="h-full bg-tertiary rounded-full" style="width: 0%"></div>
    </div>
    </div>
    <div class="flex flex-col gap-gutter-xs">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-lg text-on-surface" data-design-text-token="label-lg">مديرية التميز المؤسسي والجودة</span>
    <span class="font-mono text-mono-sm text-primary tabular-nums" data-design-text-token="mono-sm">—</span>
    </div>
    <div class="w-full h-2.5 bg-surface-container rounded-full overflow-hidden">
    <div class="h-full bg-secondary rounded-full" style="width: 0%"></div>
    </div>
    </div>
    </div>
    </article>
    <!-- Task Status Distribution Chart -->
    <article class="lg:col-span-5 bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-md">
    <header class="flex items-center justify-between">
    <div>
    <h2 class="font-headline text-headline-sm text-primary" data-design-text-token="headline-sm">توزيع المهام حسب الحالة</h2>
    <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">إجمالي — مهمة مسجلة</p>
    </div>
    <a class="font-label text-label-md text-secondary hover:underline" href="../task-management/TaskManagement.html">إدارة المهام</a>
    </header>
    <div class="flex flex-col sm:flex-row items-center gap-gutter-lg">
    <!-- Clean SVG Donut -->
    <svg aria-label="رسم بياني لتوزيع المهام" class="w-36 h-36 shrink-0" role="img" viewbox="0 0 120 120">
    <circle cx="60" cy="60" fill="none" r="46" stroke="#EFF1F4" stroke-width="14"></circle>
    <circle cx="60" cy="60" fill="none" r="46" stroke="#15633B" stroke-dasharray="185 289" stroke-dashoffset="0" stroke-width="14" transform="rotate(-90 60 60)"></circle>
    <circle cx="60" cy="60" fill="none" r="46" stroke="#92400E" stroke-dasharray="77 289" stroke-dashoffset="-185" stroke-width="14" transform="rotate(-90 60 60)"></circle>
    <circle cx="60" cy="60" fill="none" r="46" stroke="#BA1A1A" stroke-dasharray="27 289" stroke-dashoffset="-262" stroke-width="14" transform="rotate(-90 60 60)"></circle>
    <text class="fill-primary font-headline text-headline-md" font-weight="700" text-anchor="middle" x="60" y="57">—</text>
    <text class="fill-on-surface-variant font-label text-label-sm" text-anchor="middle" x="60" y="74">مكتملة</text>
    </svg>
    <div class="flex-1 flex flex-col gap-gutter-sm w-full">
    <div class="flex items-center justify-between">
    <div class="flex items-center gap-gutter-xs"><span class="w-3 h-3 rounded-full bg-success"></span><span class="font-body text-body-sm text-on-surface" data-design-text-token="body-sm">معتمدة ومكتملة</span></div>
    <span class="font-mono text-mono-sm font-semibold text-on-surface tabular-nums" data-design-text-token="mono-sm">—</span>
    </div>
    <div class="flex items-center justify-between">
    <div class="flex items-center gap-gutter-xs"><span class="w-3 h-3 rounded-full bg-warning"></span><span class="font-body text-body-sm text-on-surface" data-design-text-token="body-sm">قيد الانتظار والمراجعة</span></div>
    <span class="font-mono text-mono-sm font-semibold text-on-surface tabular-nums" data-design-text-token="mono-sm">—</span>
    </div>
    <div class="flex items-center justify-between">
    <div class="flex items-center gap-gutter-xs"><span class="w-3 h-3 rounded-full bg-error"></span><span class="font-body text-body-sm text-on-surface" data-design-text-token="body-sm">متأخرة عن الموعد</span></div>
    <span class="font-mono text-mono-sm font-semibold text-error tabular-nums" data-design-text-token="mono-sm">—</span>
    </div>
    </div>
    </div>
    </article>
    </section>
    <!-- Bottom 3 Executive Panels: Recent Activities, Upcoming Deadlines, Recent Notifications -->
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-md items-stretch">
    <!-- Recent Activities -->
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
    <header class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
    <h2 class="font-headline text-headline-sm text-primary" data-design-text-token="headline-sm">النشاطات الأخيرة</h2>
    <span aria-hidden="true" class="material-symbols-outlined text-secondary">history</span>
    </header>
    <ul class="flex flex-col gap-gutter-md"><li class="text-body-sm text-on-surface-variant">لا توجد بيانات</li></ul>
    </article>
    <!-- Upcoming Deadlines -->
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
    <header class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
    <h2 class="font-headline text-headline-sm text-primary" data-design-text-token="headline-sm">المواعيد النهائية القادمة</h2>
    <span aria-hidden="true" class="material-symbols-outlined text-warning">event_upcoming</span>
    </header>
    <ul class="flex flex-col gap-gutter-sm"><li class="text-body-sm text-on-surface-variant">لا توجد بيانات</li></ul>
    </article>
    <!-- Recent Notifications -->
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
    <header class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
    <h2 class="font-headline text-headline-sm text-primary" data-design-text-token="headline-sm">الإشعارات الحديثة</h2>
    <span aria-hidden="true" class="material-symbols-outlined text-primary">notifications_active</span>
    </header>
    <ul class="flex flex-col gap-gutter-sm"><li class="text-body-sm text-on-surface-variant">لا توجد بيانات</li></ul>
    </article>
    </section>
    </main>
    </div>
    </div>
    <!-- Lightweight Toast for Placeholder Modules -->
    <div class="hidden fixed bottom-6 left-6 z-50 bg-primary text-on-primary px-gutter-lg py-gutter-md rounded-lg shadow-sm flex items-center gap-gutter-sm" id="module-toast">
    <span aria-hidden="true" class="material-symbols-outlined text-secondary-container">info</span>
    <span class="font-body text-body-md" data-design-text-token="body-md" id="module-toast-text"></span>
    </div>
    <script src="ExecutiveDashboard.js"></script></body></html>
