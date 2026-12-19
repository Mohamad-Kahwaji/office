<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>الملف الشخصي — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="{{ asset('css/Profile.css') }}" rel="stylesheet"/>
</head>
<body class="bg-surface text-on-surface font-body min-h-[1024px]">

@php
    $authUser = $user
        ?? auth('superAdmin')->user()
        ?? auth('admin')->user()
        ?? auth('user')->user();

    $roleLabel = match (true) {
        auth('super_admin')->check() => 'مدير النظام',
        auth('admin')->check()       => 'مشرف',
        default                      => 'مستخدم',
    };
@endphp

<div class="min-h-[1024px] flex flex-col lg:flex-row">
    <div class="fixed inset-0 bg-scrim/50 z-40 hidden lg:hidden" id="sidebar-backdrop" onclick="toggleSidebar()"></div>

    <!-- القائمة الجانبية -->
    <aside class="fixed lg:static inset-y-0 right-0 z-50 w-64 shrink-0 bg-primary text-on-primary min-h-[1024px] flex flex-col justify-between transition-transform duration-surface-enter translate-x-full lg:translate-x-0" id="app-sidebar">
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
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="{{ route('index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">dashboard</span>
                    <span>لوحة التحكم الرئيسية</span>
                </a>
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors duration-state-change font-label text-label-lg" href="{{ route('talent.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">groups</span>
                    <span>بنك الكفاءات</span>
                </a>
                <a aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-secondary text-on-secondary font-label text-label-lg" href="{{ route('profile.edit') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">person</span>
                    <span>الملف الشخصي</span>
                </a>
            </nav>
        </div>
        <div class="p-gutter-md border-t border-primary-container">
            <div class="flex items-center justify-between text-on-primary-container">
                <span class="font-mono text-label-sm">v2.4 • Enterprise</span>
                <span class="font-label text-label-sm">قاعدة سرية محمية</span>
            </div>
        </div>
    </aside>

    <!-- العمود الرئيسي -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- الشريط العلوي -->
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
                <a href="{{ route('profile.edit') }}"
                   class="inline-flex items-center gap-gutter-sm px-gutter-sm py-gutter-xs rounded border border-secondary bg-surface-container-low transition-colors cursor-pointer"
                   title="الملف الشخصي">
                    <div class="flex flex-col text-right">
                        <span class="font-label text-label-md text-on-surface leading-tight">{{ $authUser?->name ?? 'المستخدم' }}</span>
                        <span class="font-label text-label-sm text-secondary leading-tight">{{ $roleLabel }}</span>
                    </div>
                    <span aria-hidden="true" class="material-symbols-outlined text-secondary text-headline-sm">person</span>
                </a>

                <form action="{{ route('logout') }}" method="POST" class="inline-flex">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded border border-outline-variant text-on-surface-variant hover:bg-error-container hover:text-on-error-container transition-colors font-label text-label-md">
                        <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">logout</span>
                        <span class="hidden md:inline">تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- المحتوى -->
        <main class="flex-1 p-gutter-md lg:p-gutter-lg max-w-[1000px] w-full mx-auto flex flex-col gap-gutter-lg">
            <section class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
                <div>
                    <nav aria-label="مسار الصفحة" class="font-label text-label-md text-on-surface-variant">
                        <a class="hover:text-secondary" href="{{ route('index') }}">لوحة التحكم</a> / <span>الملف الشخصي</span>
                    </nav>
                    <h1 class="font-headline text-headline-lg text-primary">الملف الشخصي</h1>
                    <p class="font-body text-body-md text-on-surface-variant">عرض وتحديث بيانات حسابك وكلمة المرور.</p>
                </div>
                <span class="role-badge">{{ $roleLabel }}</span>
            </section>

            @if (session('success'))
                <div class="alert-success" role="alert">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" class="flex flex-col gap-gutter-lg">
                @csrf
                @method('PUT')

                <!-- بطاقة بيانات الحساب -->
                <fieldset class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                    <legend class="sr-only">بيانات الحساب</legend>
                    <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
                        <h2 class="font-headline text-headline-sm text-primary">بيانات الحساب</h2>
                        <span class="font-label text-label-sm text-on-surface-variant">الحقول المعلّمة بـ * مطلوبة</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">الاسم *</span>
                            <input
                                class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary"
                                name="name"
                                type="text"
                                value="{{ old('name', $authUser?->name) }}"
                                placeholder="الاسم الكامل"
                                required
                            />
                            @error('name')
                                <small class="text-body-sm text-error">{{ $message }}</small>
                            @enderror
                        </label>

                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">البريد الإلكتروني *</span>
                            <input
                                class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary text-left"
                                dir="ltr"
                                name="email"
                                type="email"
                                value="{{ old('email', $authUser?->email) }}"
                                placeholder="name@example.com"
                                required
                            />
                            @error('email')
                                <small class="text-body-sm text-error">{{ $message }}</small>
                            @enderror
                        </label>
                    </div>
                </fieldset>

                <!-- بطاقة تغيير كلمة المرور -->
                <fieldset class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                    <legend class="sr-only">تغيير كلمة المرور</legend>
                    <div class="flex flex-col gap-gutter-xs border-b border-outline-variant pb-gutter-sm">
                        <h2 class="font-headline text-headline-sm text-primary">كلمة المرور</h2>
                        <p class="font-body text-body-sm text-on-surface-variant">اترك الحقلين فارغين إذا كنت لا ترغب في تغيير كلمة المرور الحالية.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">كلمة المرور الجديدة</span>
                            <div class="password-wrapper">
                                <input
                                    id="password"
                                    class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary pl-10"
                                    name="password"
                                    type="password"
                                    autocomplete="new-password"
                                    placeholder="8 أحرف على الأقل"
                                />
                                <button type="button" class="password-toggle" onclick="togglePassword('password', this)" aria-label="إظهار أو إخفاء كلمة المرور">
                                    <span class="material-symbols-outlined">visibility</span>
                                </button>
                            </div>
                            @error('password')
                                <small class="text-body-sm text-error">{{ $message }}</small>
                            @enderror
                        </label>

                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">تأكيد كلمة المرور الجديدة</span>
                            <div class="password-wrapper">
                                <input
                                    id="password_confirmation"
                                    class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary pl-10"
                                    name="password_confirmation"
                                    type="password"
                                    autocomplete="new-password"
                                    placeholder="أعد كتابة كلمة المرور"
                                />
                                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', this)" aria-label="إظهار أو إخفاء تأكيد كلمة المرور">
                                    <span class="material-symbols-outlined">visibility</span>
                                </button>
                            </div>
                        </label>
                    </div>
                </fieldset>

                <div class="flex items-center justify-end gap-gutter-sm">
                    <a class="px-gutter-md py-gutter-sm border border-outline-variant rounded font-label text-label-lg text-on-surface hover:bg-surface-container-low transition-colors" href="{{ route('index') }}">رجوع</a>
                    <button class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-sm bg-primary text-on-primary rounded font-label text-label-lg hover:bg-primary-container transition-colors" type="submit">
                        <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">save</span>
                        <span>حفظ التغييرات</span>
                    </button>
                </div>
            </form>
        </main>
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

    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('.material-symbols-outlined');
        if (!input || !icon) return;

        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        icon.textContent = isHidden ? 'visibility_off' : 'visibility';
    }
</script>
</body>
</html>
