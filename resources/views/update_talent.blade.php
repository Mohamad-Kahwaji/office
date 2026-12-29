@php
    $authUser ??= auth('superAdmin')->user()
        ?? auth('admin')->user()
        ?? auth('user')->user();

    $roleLabel ??= match (true) {
        auth('superAdmin')->check() => 'مدير النظام',
        auth('admin')->check()      => 'مشرف',
        default                     => 'مستخدم',
    };
@endphp
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>تعديل بيانات الكفاءة — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="{{ asset('css/TalentCreate.css') }}" rel="stylesheet"/>
</head>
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
            <section class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
                <div>
                    <nav aria-label="مسار الصفحة" class="font-label text-label-md text-on-surface-variant">
                        <a class="hover:text-secondary" href="{{ route('talent.index') }}">بنك الكفاءات</a> / <span>تعديل كفاءة</span>
                    </nav>
                    <h1 class="font-headline text-headline-lg text-primary">تعديل بيانات الكفاءة: {{ $talent->full_name }}</h1>
                    <p class="font-body text-body-md text-on-surface-variant">قم بتحديث البيانات المطلوبة ثم اضغط على حفظ التعديلات.</p>
                </div>
            </section>

            <form action="{{ route('talent.update', $talent->id) }}" class="flex flex-col gap-gutter-lg" id="talent-edit-form" method="POST">
                @csrf
                @method('PUT')

                <fieldset class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                    <legend class="sr-only">البيانات الأساسية</legend>
                    <h2 class="font-headline text-headline-sm text-primary border-b border-outline-variant pb-gutter-sm">البيانات الأساسية</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">الاسم الكامل *</span>
                            <input class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" name="full_name" value="{{ old('full_name', $talent->full_name) }}" placeholder="الاسم الرباعي" required type="text"/>
                            @error('full_name')
                                <small class="text-body-sm text-error">{{ $message }}</small>
                            @enderror
                        </label>

                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">سنوات الخبرة *</span>
                            <input class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" name="experience_years" value="{{ old('experience_years', $talent->experience_years) }}" placeholder="0" min="0" max="60" required type="number"/>
                            @error('experience_years')
                                <small class="text-body-sm text-error">{{ $message }}</small>
                            @enderror
                        </label>
                    </div>
                </fieldset>

                <fieldset class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                    <legend class="sr-only">المؤهل والاختصاص</legend>
                    <h2 class="font-headline text-headline-sm text-primary border-b border-outline-variant pb-gutter-sm">المؤهل والاختصاص</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">المؤهل العلمي *</span>
                            <select class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" name="qualification_id" required>
                                <option value="">اختر المؤهل</option>
                                @foreach ($qualifications as $o)
                                    <option value="{{ $o->id }}" @selected(old('qualification_id', $talent->qualification_id) == $o->id)>{{ $o->name }}</option>
                                @endforeach
                            </select>
                            @error('qualification_id')
                                <small class="text-body-sm text-error">{{ $message }}</small>
                            @enderror
                        </label>

                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">الاختصاص *</span>
                            <select class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" name="specialization_id" required>
                                <option value="">اختر الاختصاص</option>
                                @foreach ($specializations as $o)
                                    <option value="{{ $o->id }}" @selected(old('specialization_id', $talent->specialization_id) == $o->id)>{{ $o->name }}</option>
                                @endforeach
                            </select>
                            @error('specialization_id')
                                <small class="text-body-sm text-error">{{ $message }}</small>
                            @enderror
                        </label>
                    </div>
                </fieldset>

                <fieldset class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                    <legend class="sr-only">المهارات والجهة والحالة</legend>
                    <h2 class="font-headline text-headline-sm text-primary border-b border-outline-variant pb-gutter-sm">المهارات والجهة والحالة</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">المهارة</span>
                            <select class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" name="skills_id">
                                <option value="">اختر المهارة</option>
                                @foreach ($skills as $o)
                                    <option value="{{ $o->id }}" @selected(old('skills_id', $talent->skills_id) == $o->id)>{{ $o->name }}</option>
                                @endforeach
                            </select>
                            @error('skills_id')
                                <small class="text-body-sm text-error">{{ $message }}</small>
                            @enderror
                        </label>

                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">المديرية أو الجهة</span>
                            <select class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" name="directorate_id">
                                <option value="">اختر المديرية</option>
                                @foreach ($directorates as $o)
                                    <option value="{{ $o->id }}" @selected(old('directorate_id', $talent->directorate_id) == $o->id)>{{ $o->name }}</option>
                                @endforeach
                            </select>
                            @error('directorate_id')
                                <small class="text-body-sm text-error">{{ $message }}</small>
                            @enderror
                        </label>

                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">حالة المرشح</span>
                            <select class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary" name="status">
                                <option value="new" @selected(old('status', $talent->status) === 'new')>جديد</option>
                                <option value="under_review" @selected(old('status', $talent->status) === 'under_review')>قيد الدراسة</option>
                                <option value="accept" @selected(old('status', $talent->status) === 'accept')>مقبول</option>
                                <option value="reject" @selected(old('status', $talent->status) === 'reject')>مرفوض</option>
                            </select>
                            @error('status')
                                <small class="text-body-sm text-error">{{ $message }}</small>
                            @enderror
                        </label>
                    </div>
                </fieldset>

                <div class="flex items-center justify-end gap-gutter-sm">
                    <a class="px-gutter-md py-gutter-sm border border-outline-variant rounded font-label text-label-lg text-on-surface hover:bg-surface-container-low" href="{{ route('talent.index') }}">إلغاء</a>
                    <button class="px-gutter-lg py-gutter-sm bg-primary text-on-primary rounded font-label text-label-lg hover:bg-primary-container" type="submit">حفظ التعديلات</button>
                </div>
            </form>
        </main>
    </div>
</div>

<script src="{{ asset('js/TalentCreate.js') }}"></script>
</body>
</html>
