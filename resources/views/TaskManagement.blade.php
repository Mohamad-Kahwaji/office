    <!DOCTYPE html>

    <html dir="rtl" lang="ar"><head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>إدارة المهام وسير العمل — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="TaskManagement.css" rel="stylesheet"/></head>
    <body class="bg-surface text-on-surface font-body min-h-[1024px]" data-stitch-vh="min-h-[1024px]===min-h-screen">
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
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="../executive-dashboard/ExecutiveDashboard.html">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">dashboard</span>
    <span data-design-text-token="label-lg">لوحة التحكم الرئيسية</span>
    </a>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="../talent-bank/TalentBank.html">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">groups</span>
    <span data-design-text-token="label-lg">بنك الكفاءات</span>
    </a>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="../projects-programs-bank/ProjectsProgramsBank.html">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">folder_managed</span>
    <span data-design-text-token="label-lg">بنك المشاريع والبرامج</span>
    </a>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="../executive-dashboard/ExecutiveDashboard.html#work-reports">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">assessment</span>
    <span data-design-text-token="label-lg">تقارير العمل</span>
    </a>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="../executive-dashboard/ExecutiveDashboard.html#media-studio">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">perm_media</span>
    <span data-design-text-token="label-lg">الاستوديو الإعلامي</span>
    </a>
    <a aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-secondary text-on-secondary font-label text-label-lg" href="../task-management/TaskManagement.html">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">task_alt</span>
    <span data-design-text-token="label-lg">إدارة المهام</span>
    </a>
    <div class="my-gutter-xs border-t border-primary-container"></div>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="../executive-dashboard/ExecutiveDashboard.html#user-management">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">manage_accounts</span>
    <span data-design-text-token="label-lg">إدارة المستخدمين</span>
    </a>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="../executive-dashboard/ExecutiveDashboard.html#roles-permissions">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">admin_panel_settings</span>
    <span data-design-text-token="label-lg">الأدوار والصلاحيات</span>
    </a>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="../executive-dashboard/ExecutiveDashboard.html#activity-log">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">history</span>
    <span data-design-text-token="label-lg">سجل النشاطات</span>
    </a>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="../executive-dashboard/ExecutiveDashboard.html#institutional-settings">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">settings</span>
    <span data-design-text-token="label-lg">إعدادات المؤسسة</span>
    </a>
    </nav>
    </div>
    <div class="p-gutter-md border-t border-primary-container">
    <div class="flex items-center justify-between text-on-primary-container">
    <span class="font-mono text-label-sm" data-design-text-token="label-sm">v2.4 • Enterprise</span>
    <span class="font-label text-label-sm" data-design-text-token="label-sm">سير العمل والاعتماد</span>
    </div>
    </div>
    </aside>
    <!-- Main Workspace Column -->
    <div class="flex-1 flex flex-col min-w-0">
    <header class="sticky top-0 z-30 h-16 bg-surface-container-lowest border-b border-outline-variant px-gutter-md lg:px-gutter-lg flex items-center justify-between gap-gutter-md">
    <div class="flex items-center gap-gutter-md flex-1">
    <button aria-label="فتح القائمة الجانبية" class="lg:hidden p-2 rounded border border-outline-variant text-on-surface" onclick="toggleSidebar()" type="button">
    <span aria-hidden="true" class="material-symbols-outlined">menu</span>
    </button>
    <div class="relative w-full max-w-md">
    <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">search</span>
    <input class="w-full pr-10 pl-3 py-2 bg-surface-container-low border border-outline-variant rounded text-body-md text-on-surface focus:bg-surface-container-lowest focus:border-secondary" placeholder="بحث شامل في المنصة..." type="search"/>
    </div>
    </div>
    <div class="flex items-center gap-gutter-md">
    <button aria-label="مركز الإشعارات" class="relative p-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant" type="button">
    <span aria-hidden="true" class="material-symbols-outlined">notifications</span>
    <span class="absolute -top-1.5 -left-1.5 inline-flex items-center justify-center min-w-[20px] h-[20px] px-1 rounded-full bg-error text-on-error font-label text-label-sm tabular-nums">—</span>
    </button>
    <div class="h-8 w-px bg-outline-variant hidden sm:block"></div>
    <div class="hidden sm:flex items-center gap-gutter-sm">
    <div class="w-9 h-9 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-headline text-label-lg shrink-0">ن ق</div>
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
    <main class="flex-1 p-gutter-md lg:p-gutter-lg max-w-[1440px] w-full mx-auto flex flex-col gap-gutter-lg">
    <!-- Header & Actions -->
    <section class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
    <div>
    <h1 class="font-headline text-headline-lg text-primary" data-design-text-token="headline-lg">إدارة المهام وسير العمل</h1>
    <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">متابعة المهام المتكررة، تكليفات المدير، ومبادرات الموظفين مع مسار المراجعة والاعتماد.</p>
    </div>
    <div class="flex flex-wrap items-center gap-gutter-sm">
    <button class="px-gutter-md py-gutter-sm border border-outline-variant bg-surface-container-lowest rounded font-label text-label-md text-primary hover:bg-surface-container-low" onclick="alert('نموذج اقتراح مهمة بمبادرة الموظف — يرسل للمدير للاعتماد.')" type="button">اقتراح مهمة (مبادرة موظف)</button>
    <button class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm bg-primary text-on-primary rounded font-label text-label-md hover:bg-primary-container" onclick="alert('نموذج تكليف مهمة جديدة أو جدولة مهمة متكررة (يومي/أسبوعي/شهري).')" type="button">
    <span aria-hidden="true" class="material-symbols-outlined text-title-md">add_task</span>
    <span>إنشاء / تكليف مهمة</span>
    </button>
    </div>
    </section>
    <!-- Task KPIs (All 7 Metrics) -->
    <section class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-gutter-sm">
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md"><span class="font-label text-label-sm text-on-surface-variant block">إجمالي المهام</span><span class="font-headline text-headline-md text-primary tabular-nums">—</span></article>
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md"><span class="font-label text-label-sm text-on-surface-variant block">جديدة</span><span class="font-headline text-headline-md text-tertiary tabular-nums">—</span></article>
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md"><span class="font-label text-label-sm text-on-surface-variant block">قيد التنفيذ</span><span class="font-headline text-headline-md text-secondary tabular-nums">—</span></article>
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md"><span class="font-label text-label-sm text-on-surface-variant block">مكتملة ومعتمدة</span><span class="font-headline text-headline-md text-success tabular-nums">—</span></article>
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md"><span class="font-label text-label-sm text-on-surface-variant block">بانتظار الموافقة</span><span class="font-headline text-headline-md text-warning tabular-nums">—</span></article>
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md"><span class="font-label text-label-sm text-on-surface-variant block">معادة للتعديل</span><span class="font-headline text-headline-md text-warning tabular-nums">—</span></article>
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md"><span class="font-label text-label-sm text-on-surface-variant block">متأخرة</span><span class="font-headline text-headline-md text-error tabular-nums">—</span></article>
    </section>
    <!-- Filter Bar (Task Types & Views) -->
    <section class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
    <div class="flex flex-wrap items-center gap-gutter-sm">
    <span class="font-label text-label-md text-on-surface-variant">نوع المهمة:</span>
    <button class="type-btn px-gutter-sm py-1 rounded bg-primary text-on-primary font-label text-label-md" onclick="filterTasks('all', this)" type="button">الكل</button>
    <button class="type-btn px-gutter-sm py-1 rounded bg-surface-container-low text-on-surface-variant font-label text-label-md hover:bg-surface-container" onclick="filterTasks('متكررة', this)" type="button">ثابتة ومتكررة</button>
    <button class="type-btn px-gutter-sm py-1 rounded bg-surface-container-low text-on-surface-variant font-label text-label-md hover:bg-surface-container" onclick="filterTasks('تكليف', this)" type="button">بتكليف المدير</button>
    <button class="type-btn px-gutter-sm py-1 rounded bg-surface-container-low text-on-surface-variant font-label text-label-md hover:bg-surface-container" onclick="filterTasks('مبادرة', this)" type="button">بمبادرة الموظف</button>
    </div>
    <div class="flex items-center gap-gutter-xs text-body-sm text-on-surface-variant">
    <span aria-hidden="true" class="material-symbols-outlined text-secondary text-title-md">verified</span>
    <span>التقييم يعتمد على الجودة والأثر والالتزام بالوقت والمبادرة</span>
    </div>
    </section>
    <!-- Kanban Workflow Board -->
    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-gutter-md items-start">
    <!-- Column 1: جديدة / مقترحة -->
    <div class="bg-surface-container-low border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-gutter-sm">
    <header class="flex items-center justify-between pb-gutter-xs border-b border-outline-variant">
    <h2 class="font-headline text-title-md text-primary">جديدة وبانتظار الموافقة</h2>
    <span class="font-mono text-mono-sm bg-tertiary-container text-on-tertiary-container px-2 py-0.5 rounded-full">—</span>
    </header>
    <p class="text-body-sm text-on-surface-variant text-center">لا توجد بيانات</p></div>
    <!-- Column 2: قيد التنفيذ -->
    <div class="bg-surface-container-low border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-gutter-sm">
    <header class="flex items-center justify-between pb-gutter-xs border-b border-outline-variant">
    <h2 class="font-headline text-title-md text-primary">قيد التنفيذ</h2>
    <span class="font-mono text-mono-sm bg-secondary-container text-on-secondary-container px-2 py-0.5 rounded-full">—</span>
    </header>
    <p class="text-body-sm text-on-surface-variant text-center">لا توجد بيانات</p></div>
    <!-- Column 3: بانتظار المراجعة / معادة -->
    <div class="bg-surface-container-low border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-gutter-sm">
    <header class="flex items-center justify-between pb-gutter-xs border-b border-outline-variant">
    <h2 class="font-headline text-title-md text-primary">بانتظار المراجعة / معادة</h2>
    <span class="font-mono text-mono-sm bg-warning-container text-on-warning-container px-2 py-0.5 rounded-full">—</span>
    </header>
    <p class="text-body-sm text-on-surface-variant text-center">لا توجد بيانات</p></div>
    <!-- Column 4: معتمدة ومكتملة / متأخرة -->
    <div class="bg-surface-container-low border border-outline-variant rounded-lg p-gutter-md flex flex-col gap-gutter-sm">
    <header class="flex items-center justify-between pb-gutter-xs border-b border-outline-variant">
    <h2 class="font-headline text-title-md text-primary">معتمدة ومكتملة</h2>
    <span class="font-mono text-mono-sm bg-success-container text-on-success-container px-2 py-0.5 rounded-full">—</span>
    </header>
    <p class="text-body-sm text-on-surface-variant text-center">لا توجد بيانات</p></div>
    </section>
    </main>
    </div>
    </div>
    <!-- Task Detail, Discussion Thread & Manager Review Drawer -->
    <div class="hidden fixed inset-0 z-50 bg-scrim/50 flex justify-end" id="task-drawer">
    <div class="bg-surface-container-lowest w-full max-w-xl min-h-[1024px] border-r border-outline-variant flex flex-col justify-between overflow-y-auto" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <div class="p-gutter-lg flex flex-col gap-gutter-md">
    <header class="flex items-start justify-between border-b border-outline-variant pb-gutter-md">
    <div>
    <span class="font-label text-label-sm text-secondary" id="td-type">تكليف مدير</span>
    <h2 class="font-headline text-headline-md text-primary" id="td-title">—</h2>
    <span class="inline-block mt-1 px-2 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm" id="td-status">بانتظار المراجعة</span>
    </div>
    <button aria-label="إغلاق" class="p-1.5 rounded hover:bg-surface-container" onclick="closeTaskDrawer()" type="button"><span aria-hidden="true" class="material-symbols-outlined">close</span></button>
    </header>
    <!-- Discussion Thread -->
    <div>
    <h3 class="font-headline text-headline-sm text-primary mb-gutter-sm">النقاشات والتعليقات الدائمة</h3>
    <div class="flex flex-col gap-gutter-sm bg-surface-container-low p-gutter-md rounded-lg border border-outline-variant max-h-60 overflow-y-auto">
    <div class="bg-surface-container-lowest p-gutter-sm rounded border border-outline-variant">
    <div class="flex justify-between text-label-sm text-on-surface-variant mb-1"><strong>—</strong><span class="font-mono">—</span></div>
    <p class="font-body text-body-sm text-on-surface">لا توجد تعليقات</p>
    </div>
    </div>
    <div class="mt-gutter-sm flex gap-gutter-xs">
    <input class="flex-1 rounded border-outline-variant text-body-sm" placeholder="أضف تعليقاً أو أشر لعضو فريق (@)..." type="text"/>
    <button class="px-gutter-md py-gutter-xs bg-secondary text-on-secondary rounded font-label text-label-md" type="button">إرسال</button>
    </div>
    </div>
    <!-- Audit History -->
    <div>
    <h3 class="font-headline text-headline-sm text-primary mb-gutter-xs">سجل التدقيق والتغييرات</h3>
    <ul class="text-body-sm text-on-surface-variant flex flex-col gap-1"><li class="text-body-sm text-on-surface-variant">لا توجد بيانات</li></ul>
    </div>
    </div>
    <!-- Manager Review Actions -->
    <footer class="p-gutter-md border-t border-outline-variant bg-surface-container-low flex flex-wrap items-center justify-between gap-gutter-sm">
    <button class="px-gutter-md py-gutter-sm border border-warning text-warning rounded font-label text-label-md hover:bg-warning-container" onclick="alert('تمت إعادة المهمة للتعديل مع تسجيل السبب.'); closeTaskDrawer();" type="button">إعادة للتعديل</button>
    <button class="px-gutter-lg py-gutter-sm bg-success text-on-success rounded font-label text-label-md hover:opacity-90" onclick="alert('تم اعتماد وإغلاق المهمة بنجاح.'); closeTaskDrawer();" type="button">اعتماد وإكمال المهمة</button>
    </footer>
    </div>
    </div>
    <script src="TaskManagement.js"></script></body></html>
