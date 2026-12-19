    <!DOCTYPE html>

    <html dir="rtl" lang="ar"><head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>بنك المشاريع والبرامج — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="ProjectsProgramsBank.css" rel="stylesheet"/></head>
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
    <a aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-secondary text-on-secondary font-label text-label-lg" href="../projects-programs-bank/ProjectsProgramsBank.html">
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
    <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="../task-management/TaskManagement.html">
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
    <span class="font-label text-label-sm" data-design-text-token="label-sm">بنية موحدة</span>
    </div>
    </div>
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
    <!-- Main Content -->
    <main class="flex-1 p-gutter-md lg:p-gutter-lg max-w-[1440px] w-full mx-auto flex flex-col gap-gutter-lg">
    <!-- Module Header + 3-Section Tabs -->
    <section class="flex flex-col gap-gutter-md">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
    <div>
    <h1 class="font-headline text-headline-lg text-primary" data-design-text-token="headline-lg">بنك المشاريع والبرامج</h1>
    <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">إدارة المشاريع الحالية، الأرشيف الموحد للمشاريع الأخرى، ومستودع ملفات البرامج (Word و PDF).</p>
    </div>
    <button class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm bg-primary text-on-primary rounded font-label text-label-lg hover:bg-primary-container" onclick="openProjectModal()" type="button">
    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">add</span>
    <span data-design-text-token="label-lg">إضافة مشروع جديد</span>
    </button>
    </div>
    <!-- 3 Exact Section Tabs -->
    <div aria-label="أقسام بنك المشاريع والبرامج" class="flex flex-wrap gap-gutter-xs border-b border-outline-variant" role="tablist">
    <button aria-selected="true" class="tab-btn px-gutter-lg py-gutter-sm font-label text-label-lg border-b-2 border-secondary text-primary bg-surface-container-lowest rounded-t" onclick="switchTab('current', this)" role="tab" type="button">
                1. المشاريع الحالية (0)</button>
    <button aria-selected="false" class="tab-btn px-gutter-lg py-gutter-sm font-label text-label-lg border-b-2 border-transparent text-on-surface-variant hover:text-primary" onclick="switchTab('archive', this)" role="tab" type="button">
                2. المشاريع الأخرى (الأرشيف الموحد)
                </button>
    <button aria-selected="false" class="tab-btn px-gutter-lg py-gutter-sm font-label text-label-lg border-b-2 border-transparent text-on-surface-variant hover:text-primary" onclick="switchTab('programs', this)" role="tab" type="button">
                3. بنك البرامج (مستودع الملفات)
                </button>
    </div>
    </section>
    <!-- SECTION 1: المشاريع الحالية -->
    <section class="flex flex-col gap-gutter-md" id="tab-current">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md"><p class="text-body-sm text-on-surface-variant">لا توجد بيانات</p></div>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter-md items-stretch">
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-sm">
    <div class="flex items-start justify-between gap-gutter-sm">
    <h2 class="font-headline text-headline-sm text-primary">مبادرة سفراء القيم المؤسسية</h2>
    <span class="px-gutter-sm py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm shrink-0">قيد التنفيذ</span>
    </div>
    <p class="font-body text-body-sm text-on-surface-variant">ترسيخ منظومة القيم المؤسسية عبر سفراء معتمدين في كل مديرية وتنفيذ ورش تفاعلية.</p>
    <div class="text-body-sm text-on-surface-variant flex flex-col gap-1">
    <span><strong>الجهة المستفيدة:</strong> كافة المديريات</span>
    <span><strong>المسؤول:</strong> —</span>
    <span><strong>الفترة:</strong> — إلى —</span>
    </div>
    </div>
    <div class="flex flex-col gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-md text-on-surface-variant">نسبة الإنجاز</span>
    <span class="font-mono text-mono-sm font-semibold text-secondary tabular-nums">—</span>
    </div>
    <div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
    <div class="h-full bg-secondary rounded-full" style="width: 0%"></div>
    </div>
    <button class="mt-1 w-full py-gutter-xs border border-outline-variant rounded font-label text-label-md text-primary hover:bg-surface-container-low" onclick="openProjectDetail('مبادرة سفراء القيم المؤسسية')" type="button">عرض تفاصيل المشروع</button>
    </div>
    </article>
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-sm">
    <div class="flex items-start justify-between gap-gutter-sm">
    <h2 class="font-headline text-headline-sm text-primary">برنامج التهيئة الثقافية للموظفين الجدد</h2>
    <span class="px-gutter-sm py-0.5 rounded-full bg-tertiary-container text-on-tertiary-container font-label text-label-sm shrink-0">قيد التخطيط</span>
    </div>
    <p class="font-body text-body-sm text-on-surface-variant">بناء رحلة اندماج ثقافي متكاملة للمنضمين الجدد تتضمن الدليل المعرفي ولقاءات التعريف.</p>
    <div class="text-body-sm text-on-surface-variant flex flex-col gap-1">
    <span><strong>الجهة المستفيدة:</strong> مديرية الموارد البشرية</span>
    <span><strong>المسؤول:</strong> —</span>
    <span><strong>الفترة:</strong> — إلى —</span>
    </div>
    </div>
    <div class="flex flex-col gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-md text-on-surface-variant">نسبة الإنجاز</span>
    <span class="font-mono text-mono-sm font-semibold text-primary tabular-nums">—</span>
    </div>
    <div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
    <div class="h-full bg-primary rounded-full" style="width: 0%"></div>
    </div>
    <button class="mt-1 w-full py-gutter-xs border border-outline-variant rounded font-label text-label-md text-primary hover:bg-surface-container-low" onclick="openProjectDetail('برنامج التهيئة الثقافية للموظفين الجدد')" type="button">عرض تفاصيل المشروع</button>
    </div>
    </article>
    <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-sm">
    <div class="flex items-start justify-between gap-gutter-sm">
    <h2 class="font-headline text-headline-sm text-primary">مؤشر قياس الولاء والانتماء المؤسسي</h2>
    <span class="px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm shrink-0">مكتمل</span>
    </div>
    <p class="font-body text-body-sm text-on-surface-variant">تطوير أداة القياس السنوية وتحليل الفجوات الثقافية عبر استطلاعات شاملة.</p>
    <div class="text-body-sm text-on-surface-variant flex flex-col gap-1">
    <span><strong>الجهة المستفيدة:</strong> الإدارة العليا</span>
    <span><strong>المسؤول:</strong> —</span>
    <span><strong>الفترة:</strong> — إلى —</span>
    </div>
    </div>
    <div class="flex flex-col gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
    <div class="flex items-center justify-between">
    <span class="font-label text-label-md text-on-surface-variant">نسبة الإنجاز</span>
    <span class="font-mono text-mono-sm font-semibold text-success tabular-nums">—</span>
    </div>
    <div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
    <div class="h-full bg-success rounded-full" style="width: 0%"></div>
    </div>
    <button class="mt-1 w-full py-gutter-xs border border-outline-variant rounded font-label text-label-md text-primary hover:bg-surface-container-low" onclick="openProjectDetail('مؤشر قياس الولاء والانتماء المؤسسي')" type="button">عرض تفاصيل المشروع</button>
    </div>
    </article>
    </div>
    </section>
    <!-- SECTION 2: المشاريع الأخرى (Unified Archive) -->
    <section class="hidden flex-col gap-gutter-md" id="tab-archive">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden">
    <div class="p-gutter-md border-b border-outline-variant bg-surface-container-low flex flex-wrap items-center justify-between gap-gutter-md">
    <div class="relative w-full sm:w-80">
    <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">search</span>
    <input class="w-full pr-10 pl-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md" placeholder="ابحث في الأرشيف الموحد..." type="search"/>
    </div>
    <div class="flex flex-wrap items-center gap-gutter-sm">
    <select aria-label="تصنيف المشروع المؤرشف" class="px-gutter-md py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-sm">
    <option>كل التصنيفات</option>
    <option>المشاريع المقترحة</option>
    <option>المشاريع المستقبلية</option>
    <option>المشاريع المؤجلة</option>
    <option>المشاريع المنتهية</option>
    </select>
    <input aria-label="تصفية بالتاريخ" class="px-gutter-md py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-sm" type="month"/>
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
    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant">إجراء النقل</th>
    </tr>
    </thead>
    <tbody class="divide-y divide-outline-variant"><tr><td class="p-gutter-lg text-center text-on-surface-variant" colspan="5">لا توجد بيانات</td></tr></tbody>
    </table>
    </div>
    </div>
    </section>
    <!-- SECTION 3: بنك البرامج (Simple Centralized Word & PDF Repository ONLY) -->
    <section class="hidden flex-col gap-gutter-md" id="tab-programs">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden">
    <div class="p-gutter-md border-b border-outline-variant bg-surface-container-low flex flex-wrap items-center justify-between gap-gutter-md">
    <div class="flex flex-wrap items-center gap-gutter-sm flex-1">
    <div class="relative w-full sm:w-72">
    <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">search</span>
    <input class="w-full pr-10 pl-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md" id="doc-search" oninput="filterDocs()" placeholder="ابحث باسم الملف أو التصنيف..." type="search"/>
    </div>
    <select aria-label="تصنيف الملف" class="px-gutter-md py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-sm" id="doc-cat" onchange="filterDocs()">
    <option value="">كل التصنيفات</option>
    <option value="أدلة استرشادية">أدلة استرشادية</option>
    <option value="برامج تدريبية">برامج تدريبية</option>
    <option value="لوائح ومواثيق">لوائح ومواثيق</option>
    </select>
    </div>
    <label class="inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm bg-secondary text-on-secondary rounded font-label text-label-md cursor-pointer hover:bg-on-secondary-container">
    <span aria-hidden="true" class="material-symbols-outlined text-title-md">upload_file</span>
    <span>رفع ملف (PDF / DOC / DOCX)</span>
    <input accept=".pdf,.doc,.docx" class="hidden" onchange="alert('تم التحقق من صيغة الملف (Word/PDF) وجاهزيته للرفع الآمن.')" type="file"/>
    </label>
    </div>
    <div class="overflow-x-auto">
    <table class="w-full text-right border-collapse">
    <thead class="bg-surface-container-low border-b border-outline-variant">
    <tr>
    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant">اسم الملف</th>
    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant">نوع الملف</th>
    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant">التصنيف</th>
    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant">تاريخ الرفع</th>
    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant">اسم الرافع</th>
    <th class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface-variant">الإجراءات</th>
    </tr>
    </thead>
    <tbody class="divide-y divide-outline-variant" id="doc-tbody"><tr><td class="p-gutter-lg text-center text-on-surface-variant" colspan="6">لا توجد بيانات</td></tr></tbody>
    </table>
    </div>
    </div>
    </section>
    </main>
    </div>
    </div>
    <!-- Create Project Modal (All 14 Required Project Fields) -->
    <div class="hidden fixed inset-0 z-50 bg-scrim/60 flex items-center justify-center p-gutter-md overflow-y-auto" id="project-modal">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl w-full max-w-3xl max-h-[921px] flex flex-col overflow-hidden" data-stitch-vh="max-h-[921px]===max-h-[90vh]">
    <header class="px-gutter-lg py-gutter-md border-b border-outline-variant bg-surface-container-low flex items-center justify-between">
    <h2 class="font-headline text-headline-md text-primary">إضافة مشروع جديد</h2>
    <button class="p-1.5 rounded hover:bg-surface-container" onclick="closeProjectModal()" type="button"><span aria-hidden="true" class="material-symbols-outlined">close</span></button>
    </header>
    <form class="p-gutter-lg overflow-y-auto grid grid-cols-1 md:grid-cols-2 gap-gutter-md" onsubmit="event.preventDefault(); closeProjectModal();">
    <label class="flex flex-col gap-gutter-xs md:col-span-2"><span class="font-label text-label-md">اسم المشروع *</span><input class="rounded border-outline-variant text-body-md" required="" type="text"/></label>
    <label class="flex flex-col gap-gutter-xs md:col-span-2"><span class="font-label text-label-md">وصف المشروع *</span><textarea class="rounded border-outline-variant text-body-md" required="" rows="2"></textarea></label>
    <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-md">أهداف المشروع</span><input class="rounded border-outline-variant text-body-md" type="text"/></label>
    <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-md">القيمة المؤسسية المستهدفة</span><input class="rounded border-outline-variant text-body-md" placeholder="الشفافية، الانتماء، الابتكار..." type="text"/></label>
    <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-md">الجهة أو المديرية المستفيدة</span><input class="rounded border-outline-variant text-body-md" type="text"/></label>
    <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-md">المسؤول عن المشروع</span><input class="rounded border-outline-variant text-body-md" type="text"/></label>
    <label class="flex flex-col gap-gutter-xs md:col-span-2"><span class="font-label text-label-md">فريق العمل</span><input class="rounded border-outline-variant text-body-md" placeholder="أسماء أعضاء الفريق" type="text"/></label>
    <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-md">تاريخ البداية</span><input class="rounded border-outline-variant text-body-md" type="date"/></label>
    <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-md">تاريخ النهاية</span><input class="rounded border-outline-variant text-body-md" type="date"/></label>
    <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-md">مراحل التنفيذ</span><input class="rounded border-outline-variant text-body-md" placeholder="التحليل، التصميم، التنفيذ..." type="text"/></label>
    <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-md">نسبة الإنجاز (%)</span><input class="rounded border-outline-variant text-body-md" max="100" min="0" type="number" value="0"/></label>
    <label class="flex flex-col gap-gutter-xs md:col-span-2"><span class="font-label text-label-md">النتائج المتوقعة</span><input class="rounded border-outline-variant text-body-md" type="text"/></label>
    <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-md">الملاحظات</span><input class="rounded border-outline-variant text-body-md" type="text"/></label>
    <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-md">الملفات المرفقة</span><input class="text-body-sm" multiple="" type="file"/></label>
    <div class="md:col-span-2 flex justify-end gap-gutter-sm pt-gutter-md border-t border-outline-variant">
    <button class="px-gutter-md py-gutter-sm border border-outline-variant rounded font-label text-label-lg" onclick="closeProjectModal()" type="button">إلغاء</button>
    <button class="px-gutter-lg py-gutter-sm bg-primary text-on-primary rounded font-label text-label-lg" type="submit">حفظ المشروع</button>
    </div>
    </form>
    </div>
    </div>
    <script src="ProjectsProgramsBank.js"></script></body></html>
