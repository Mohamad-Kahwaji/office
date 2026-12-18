    <!DOCTYPE html>

    <html dir="rtl" lang="ar"><head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>بنك الكفاءات — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="TalentBank.css" rel="stylesheet"/></head>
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
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="../executive-dashboard/ExecutiveDashboard.html">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">dashboard</span>
    <span data-design-text-token="label-lg">لوحة التحكم الرئيسية</span>
    </a>
    <a aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-secondary text-on-secondary font-label text-label-lg" href="../talent-bank/TalentBank.html">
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
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="../executive-dashboard/ExecutiveDashboard.html#media-studio">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">perm_media</span>
    <span data-design-text-token="label-lg">الاستوديو الإعلامي</span>
    </a>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="../task-management/TaskManagement.html">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">task_alt</span>
    <span data-design-text-token="label-lg">إدارة المهام</span>
    </a>
    <div class="my-gutter-xs border-t border-primary-container"></div>
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="../executive-dashboard/ExecutiveDashboard.html#user-management">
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
    <div class="w-9 h-9 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-headline text-label-lg shrink-0">ن ق</div>
    <div class="flex flex-col">
    <span class="font-label text-label-lg text-on-surface leading-tight" data-design-text-token="label-lg">—</span>
    <span class="font-label text-label-sm text-secondary" data-design-text-token="label-sm">مدير إدارة الثقافة المؤسسية</span>
    </div>
    </div>
    <a class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded border border-outline-variant text-on-surface-variant hover:bg-error-container hover:text-on-error-container transition-colors font-label text-label-md" href="../auth/Login.html">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">logout</span>
    <span class="hidden md:inline" data-design-text-token="label-md">تسجيل الخروج</span>
    </a>
    </div>
    </header>
    <!-- Main Content -->
    <main class="flex-1 p-gutter-md lg:p-gutter-lg max-w-[1440px] w-full mx-auto flex flex-col gap-gutter-lg">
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
    <button class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm bg-secondary text-on-secondary rounded font-label text-label-lg hover:bg-on-secondary-container transition-colors" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" onclick="openAddModal()" type="button">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">person_add</span>
    <span data-design-text-token="label-lg">إضافة كفاءة جديدة</span>
    </button>
    </section>
    <!-- Talent Bank Dashboard: 4 KPIs + Specialization Distribution -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-stretch">
    <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-gutter-md">
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm">
    <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">إجمالي الكفاءات المسجلة</span>
    <span class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">—</span>
    </article>
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm">
    <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">المرشحون الجدد</span>
    <span class="font-headline text-headline-lg text-tertiary tabular-nums" data-design-text-token="headline-lg">—</span>
    </article>
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm">
    <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">قيد الدراسة</span>
    <span class="font-headline text-headline-lg text-warning tabular-nums" data-design-text-token="headline-lg">—</span>
    </article>
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm">
    <span class="font-label text-label-md text-on-surface-variant" data-design-text-token="label-md">المرشحون المعتمدون</span>
    <span class="font-headline text-headline-lg text-success tabular-nums" data-design-text-token="headline-lg">—</span>
    </article>
    </div>
    <!-- Specialization Distribution -->
    <article class="lg:col-span-5 bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex flex-col justify-between gap-gutter-sm">
    <h2 class="font-title text-title-md text-primary" data-design-text-token="title-md">توزيع الكفاءات حسب الاختصاص</h2>
    <div class="grid grid-cols-2 gap-gutter-sm">
    <div class="flex items-center justify-between p-gutter-xs rounded bg-surface-container-low">
    <span class="font-body text-body-sm text-on-surface" data-design-text-token="body-sm">التطوير التنظيمي</span>
    <span class="font-mono text-mono-sm text-secondary font-semibold tabular-nums" data-design-text-token="mono-sm">—</span>
    </div>
    <div class="flex items-center justify-between p-gutter-xs rounded bg-surface-container-low">
    <span class="font-body text-body-sm text-on-surface" data-design-text-token="body-sm">الاتصال المؤسسي</span>
    <span class="font-mono text-mono-sm text-secondary font-semibold tabular-nums" data-design-text-token="mono-sm">—</span>
    </div>
    <div class="flex items-center justify-between p-gutter-xs rounded bg-surface-container-low">
    <span class="font-body text-body-sm text-on-surface" data-design-text-token="body-sm">التدريب وبناء القدرات</span>
    <span class="font-mono text-mono-sm text-secondary font-semibold tabular-nums" data-design-text-token="mono-sm">—</span>
    </div>
    <div class="flex items-center justify-between p-gutter-xs rounded bg-surface-container-low">
    <span class="font-body text-body-sm text-on-surface" data-design-text-token="body-sm">إدارة الفعاليات والتطوع</span>
    <span class="font-mono text-mono-sm text-secondary font-semibold tabular-nums" data-design-text-token="mono-sm">—</span>
    </div>
    </div>
    </article>
    </section>
    <!-- Search & Multi-Filter Directory Table -->
    <section class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden" data-component-id="table-interactive" data-component-type="table" data-component-variant="interactive">
    <div class="p-gutter-md border-b border-outline-variant bg-surface-container-low flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">
    <div class="relative flex-1 max-w-md">
    <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">search</span>
    <input class="w-full pr-10 pl-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface focus:border-secondary focus:ring-1 focus:ring-secondary" id="talent-search" oninput="filterTalents()" placeholder="ابحث بالاسم، المؤهل، الاختصاص، المهارات، أو المديرية..." type="search"/>
    </div>
    <div class="flex flex-wrap items-center gap-gutter-sm">
    <select aria-label="تصفية حسب الحالة" class="px-gutter-md py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-sm text-on-surface focus:border-secondary" id="status-filter" onchange="filterTalents()">
    <option value="">كل الحالات</option>
    <option value="جديد">جديد</option>
    <option value="قيد الدراسة">قيد الدراسة</option>
    <option value="معتمد">معتمد</option>
    <option value="غير معتمد">غير معتمد</option>
    <option value="مؤرشف">مؤرشف</option>
    </select>
    <select aria-label="تصفية حسب المديرية" class="px-gutter-md py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-sm text-on-surface focus:border-secondary" id="directorate-filter" onchange="filterTalents()">
    <option value="">كل المديريات والجهات</option>
    <option value="إدارة الثقافة المؤسسية">إدارة الثقافة المؤسسية</option>
    <option value="مديرية الموارد البشرية">مديرية الموارد البشرية</option>
    <option value="مديرية الاتصال المؤسسي">مديرية الاتصال المؤسسي</option>
    <option value="مستقل / متطوع">مستقل / متطوع</option>
    </select>
    </div>
    </div>
    <div class="overflow-x-auto">
    <table class="w-full text-right border-collapse">
    <thead class="bg-surface-container-low border-b border-outline-variant">
    <tr>
    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant" scope="col">الاسم الكامل</th>
    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant" scope="col">المؤهل العلمي</th>
    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant" scope="col">الاختصاص</th>
    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant" scope="col">سنوات الخبرة</th>
    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant" scope="col">المهارات</th>
    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant" scope="col">المديرية أو الجهة</th>
    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant" scope="col">تاريخ التسجيل</th>
    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant" scope="col">حالة المرشح</th>
    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant" scope="col">الإجراءات</th>
    </tr>
    </thead>
    <tbody class="divide-y divide-outline-variant" id="talent-tbody"><tr><td class="p-gutter-lg text-center text-on-surface-variant" colspan="9">لا توجد بيانات</td></tr></tbody>
    </table>
    </div>
    <div class="p-gutter-md border-t border-outline-variant bg-surface-container-low flex items-center justify-between">
    <span class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">عرض 0 من أصل 0 مرشحاً</span>
    <div class="flex items-center gap-gutter-xs">
    <button class="px-gutter-sm py-gutter-xs border border-outline-variant bg-surface-container-lowest rounded font-label text-label-md text-on-surface-variant" type="button">السابق</button>
    <button class="px-gutter-sm py-gutter-xs border border-primary bg-primary text-on-primary rounded font-label text-label-md" type="button">—</button>
    <button class="px-gutter-sm py-gutter-xs border border-outline-variant bg-surface-container-lowest rounded font-label text-label-md text-on-surface-variant" type="button">—</button>
    <button class="px-gutter-sm py-gutter-xs border border-outline-variant bg-surface-container-lowest rounded font-label text-label-md text-on-surface-variant" type="button">التالي</button>
    </div>
    </div>
    </section>
    </main>
    </div>
    </div>
    <!-- Add Candidate Modal (All 15 Required Fields) -->
    <div class="hidden fixed inset-0 z-50 bg-scrim/60 flex items-center justify-center p-gutter-md overflow-y-auto" id="add-modal">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl w-full max-w-3xl max-h-[921px] flex flex-col overflow-hidden shadow-sm" data-stitch-vh="max-h-[921px]===max-h-[90vh]">
    <header class="px-gutter-lg py-gutter-md border-b border-outline-variant bg-surface-container-low flex items-center justify-between">
    <h2 class="font-headline text-headline-md text-primary" data-design-text-token="headline-md">إضافة كفاءة جديدة</h2>
    <button aria-label="إغلاق" class="p-1.5 rounded hover:bg-surface-container text-on-surface-variant" onclick="closeAddModal()" type="button">
    <span aria-hidden="true" class="material-symbols-outlined">close</span>
    </button>
    </header>
    <form class="p-gutter-lg overflow-y-auto grid grid-cols-1 md:grid-cols-2 gap-gutter-md" onsubmit="event.preventDefault(); closeAddModal();">
    <label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-on-surface">الاسم الكامل *</span>
    <input class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" placeholder="الاسم الرباعي" required="" type="text"/>
    </label>
    <label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-on-surface">رقم الهاتف *</span>
    <input class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" placeholder="05XXXXXXXX" required="" type="tel"/>
    </label>
    <label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-on-surface">البريد الإلكتروني *</span>
    <input class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" placeholder="name@organization.gov.sa" required="" type="email"/>
    </label>
    <label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-on-surface">المؤهل العلمي *</span>
    <select class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary">
    <option>دكتوراه</option><option>ماجستير</option><option>بكالوريوس</option><option>دبلوم</option>
    </select>
    </label>
    <label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-on-surface">الجامعة</span>
    <input class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" placeholder="اسم الجامعة أو المؤسسة الأكاديمية" type="text"/>
    </label>
    <label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-on-surface">الاختصاص *</span>
    <input class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" placeholder="مثال: التطوير التنظيمي" required="" type="text"/>
    </label>
    <label class="flex flex-col gap-gutter-xs md:col-span-2">
    <span class="font-label text-label-md text-on-surface">الخبرات المهنية</span>
    <textarea class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" placeholder="ملخص المسيرة المهنية وسنوات الخبرة..." rows="2"></textarea>
    </label>
    <label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-on-surface">المهارات</span>
    <input class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" placeholder="مفصولة بفاصلة" type="text"/>
    </label>
    <label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-on-surface">اللغات</span>
    <input class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" placeholder="—..." type="text"/>
    </label>
    <label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-on-surface">الخبرات التطوعية</span>
    <input class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" placeholder="المبادرات والأنشطة التطوعية" type="text"/>
    </label>
    <label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-on-surface">مجالات الاهتمام</span>
    <input class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" placeholder="القيم، الابتكار، التطوع..." type="text"/>
    </label>
    <label class="flex flex-col gap-gutter-xs md:col-span-2">
    <span class="font-label text-label-md text-on-surface">الملاحظات</span>
    <textarea class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" rows="2"></textarea>
    </label>
    <label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-on-surface">صورة شخصية (اختياري)</span>
    <input accept="image/*" class="text-body-sm text-on-surface-variant" type="file"/>
    </label>
    <label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-on-surface">رفع السيرة الذاتية (PDF أو DOCX) *</span>
    <input accept=".pdf,.docx,.doc" class="text-body-sm text-on-surface-variant" type="file"/>
    </label>
    <label class="flex flex-col gap-gutter-xs md:col-span-2">
    <span class="font-label text-label-md text-on-surface">رفع الوثائق الداعمة</span>
    <input class="text-body-sm text-on-surface-variant" multiple="" type="file"/>
    </label>
    <div class="md:col-span-2 flex items-center justify-end gap-gutter-sm pt-gutter-md border-t border-outline-variant">
    <button class="px-gutter-md py-gutter-sm border border-outline-variant rounded font-label text-label-lg text-on-surface" onclick="closeAddModal()" type="button">إلغاء</button>
    <button class="px-gutter-lg py-gutter-sm bg-primary text-on-primary rounded font-label text-label-lg hover:bg-primary-container" type="submit">حفظ ملف الكفاءة</button>
    </div>
    </form>
    </div>
    </div>
    <!-- Candidate Profile Slide-Over Drawer (View & Edit Modes) -->
    <div class="hidden fixed inset-0 z-50 bg-scrim/50 flex justify-end" id="profile-drawer">
    <div class="bg-surface-container-lowest w-full max-w-xl min-h-[1024px] border-r border-outline-variant flex flex-col justify-between overflow-y-auto" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <div class="p-gutter-lg flex flex-col gap-gutter-lg">
    <header class="flex items-start justify-between border-b border-outline-variant pb-gutter-md">
    <div>
    <h2 class="font-headline text-headline-md text-primary" data-design-text-token="headline-md" id="profile-name">—</h2>
    <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md" id="profile-sub">—</p>
    </div>
    <div class="flex items-center gap-gutter-xs">
    <button class="px-gutter-sm py-1.5 border border-outline-variant rounded font-label text-label-md text-primary hover:bg-surface-container-low" onclick="toggleProfileEdit()" type="button">وضع التعديل</button>
    <button aria-label="إغلاق" class="p-1.5 rounded hover:bg-surface-container text-on-surface-variant" onclick="closeProfile()" type="button">
    <span aria-hidden="true" class="material-symbols-outlined">close</span>
    </button>
    </div>
    </header>
    <div class="grid grid-cols-2 gap-gutter-md bg-surface-container-low p-gutter-md rounded-lg border border-outline-variant">
    <div><span class="font-label text-label-sm text-on-surface-variant block">الحالة الحالية</span><span class="font-label text-label-lg text-success" id="profile-status">معتمد</span></div>
    <div><span class="font-label text-label-sm text-on-surface-variant block">الهاتف (محمي)</span><span class="font-mono text-mono-sm text-on-surface">—</span></div>
    <div><span class="font-label text-label-sm text-on-surface-variant block">البريد الإلكتروني</span><span class="font-mono text-mono-sm text-on-surface">—</span></div>
    <div><span class="font-label text-label-sm text-on-surface-variant block">اللغات</span><span class="font-body text-body-sm text-on-surface">—</span></div>
    </div>
    <div>
    <h3 class="font-headline text-headline-sm text-primary mb-gutter-sm">مرفقات السيرة الذاتية والوثائق</h3>
    <div class="p-gutter-sm rounded border border-outline-variant flex items-center justify-between">
    <div class="flex items-center gap-gutter-sm">
    <span aria-hidden="true" class="material-symbols-outlined text-error">picture_as_pdf</span>
    <span class="font-body text-body-md text-on-surface">—</span>
    </div>
    <button class="px-gutter-sm py-1 bg-secondary text-on-secondary rounded font-label text-label-sm" type="button">تنزيل</button>
    </div>
    </div>
    <div>
    <h3 class="font-headline text-headline-sm text-primary mb-gutter-sm">سجل النشاطات على الملف</h3>
    <ul class="flex flex-col gap-gutter-sm border-r-2 border-outline-variant pr-gutter-md"><li class="text-body-sm text-on-surface-variant">لا توجد بيانات</li></ul>
    </div>
    </div>
    <footer class="p-gutter-md border-t border-outline-variant bg-surface-container-low flex justify-end gap-gutter-sm">
    <button class="px-gutter-md py-gutter-sm border border-outline-variant rounded font-label text-label-md" onclick="closeProfile()" type="button">إغلاق</button>
    </footer>
    </div>
    </div>
    <script src="TalentBank.js"></script></body></html>
