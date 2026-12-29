<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>دخول الإدارة — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('css/Auth/Login.css') }}"/>
    <link href="{{ asset('css/theme-moad-hex.css') }}" rel="stylesheet"/>
</head>
<body class="bg-surface text-on-surface font-body flex flex-col justify-center items-center p-gutter-md lg:p-gutter-xl" style="min-height: 100vh;">
<main class="w-full max-w-md bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-xl shadow-sm flex flex-col gap-gutter-lg">
    <header class="flex flex-col items-center text-center gap-gutter-sm">
        <div class="w-14 h-14 rounded-lg bg-primary text-on-primary flex items-center justify-center">
            <span aria-hidden="true" class="material-symbols-outlined text-display-lg">account_balance</span>
        </div>
        <div>
            <h1 class="font-headline text-headline-md text-primary" data-design-text-token="headline-md">منصة الثقافة المؤسسية</h1>
            <p class="font-mono text-mono-sm text-secondary" data-design-text-token="mono-sm">Institutional Culture Hub</p>
        </div>
        <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">
            بوابة الدخول الموحدة لإدارة الثقافة المؤسسية والوحدات التنظيمية
        </p>
    </header>

    <form action="{{ route('login.submit') }}" method="POST" class="flex flex-col gap-gutter-md">
        @csrf

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">البريد الإلكتروني المؤسسي</span>
            <div class="relative">
                <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">person</span>
                <input class="w-full pr-10 pl-gutter-md py-gutter-sm bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface placeholder:text-outline focus:border-secondary focus:ring-1 focus:ring-secondary"
                       id="email"
                       name="email"
                       type="email"
                       value="{{ old('email') }}"
                       autocomplete="email"
                       placeholder="superadmin@culture.gov.sy"
                       required/>
            </div>
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">كلمة المرور</span>
            <div class="relative">
                <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">lock</span>
                <input autocomplete="current-password"
                       class="w-full pr-10 pl-10 py-gutter-sm bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface placeholder:text-outline focus:border-secondary focus:ring-1 focus:ring-secondary"
                       id="password"
                       name="password"
                       placeholder="••••••••••••"
                       required
                       type="password"/>
                <button aria-label="إظهار أو إخفاء كلمة المرور" class="absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary" onclick="togglePassword()" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm" id="eye-icon">visibility</span>
                </button>
            </div>
        </label>

        <div class="flex items-center justify-between">
            <label class="inline-flex items-center gap-gutter-xs cursor-pointer">
                <input class="rounded border-outline-variant text-secondary focus:ring-secondary"
                       name="remember"
                       type="checkbox"
                       value="1"
                       @checked(old('remember'))/>
                <span class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">تذكرني على هذا الجهاز</span>
            </label>
<a class="font-label text-label-md text-secondary hover:underline" data-design-text-token="label-md" href="{{ route('password.request') }}">نسيت كلمة المرور؟</a>        </div>


    @if (session('success'))
        <div class="p-gutter-sm rounded font-body text-body-sm" role="alert" style="background-color: #e6f4ea; color: #137333; border: 1px solid #b7dfbf;">
            {{ session('success') }}
        </div>
    @endif
        @if ($errors->any())
            <div class="p-gutter-sm rounded bg-error-container text-on-error-container font-body text-body-sm" id="login-error" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <button class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm bg-primary text-on-primary rounded font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change" type="submit">
            <span aria-hidden="true" class="material-symbols-outlined text-title-md">login</span>
            <span data-design-text-token="label-lg">تسجيل الدخول</span>
        </button>
    </form>

    <p class="text-center text-body-sm mt-gutter-md">
        <a class="text-secondary hover:underline" href="{{ route('register') }}">
            ليس لديك حساب؟ إنشاء حساب
        </a>
    </p>

    <footer class="pt-gutter-md border-t border-outline-variant flex items-center justify-center gap-gutter-xs text-on-surface-variant">
        <span aria-hidden="true" class="material-symbols-outlined text-title-md text-secondary">verified_user</span>
        <span class="font-body text-body-sm" data-design-text-token="body-sm">جلسة مشفرة ومحمية بصلاحيات الأدوار</span>
    </footer>
</main>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('eye-icon');
        if (!input || !icon) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        icon.textContent = show ? 'visibility_off' : 'visibility';
    }

    function showResetNote(event) {
        event.preventDefault();
        alert('يرجى التواصل مع مدير النظام لإعادة تعيين كلمة المرور.');
    }
</script>
</body>
</html>
