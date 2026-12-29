<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>استعادة كلمة المرور — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('css/Auth/Login.css') }}"/>
    <link href="{{ asset('css/theme-moad-hex.css') }}" rel="stylesheet"/>
</head>
<body class="bg-surface text-on-surface font-body flex flex-col justify-center items-center p-gutter-md lg:p-gutter-xl" style="min-height: 100vh;">
<main class="w-full max-w-md bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-xl shadow-sm flex flex-col gap-gutter-lg">
    <header class="flex flex-col items-center text-center gap-gutter-sm">
        <div class="w-14 h-14 rounded-lg bg-primary text-on-primary flex items-center justify-center">
            <span aria-hidden="true" class="material-symbols-outlined text-display-lg">lock_reset</span>
        </div>
        <div>
            <h1 class="font-headline text-headline-md text-primary" data-design-text-token="headline-md">استعادة كلمة المرور</h1>
            <p class="font-mono text-mono-sm text-secondary" data-design-text-token="mono-sm">Institutional Culture Hub</p>
        </div>
        <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">
            أدخل بريدك الإلكتروني المسجّل وسنرسل لك رمز تحقق مكوّن من 6 أرقام
        </p>
    </header>

    <form action="{{ route('password.sendOtp') }}" method="POST" class="flex flex-col gap-gutter-md">
        @csrf

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">البريد الإلكتروني </span>
            <div class="relative">
                <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">mail</span>
                <input class="w-full pr-10 pl-gutter-md py-gutter-sm bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface placeholder:text-outline focus:border-secondary focus:ring-1 focus:ring-secondary"
                       id="email"
                       name="email"
                       type="email"
                       value="{{ old('email') }}"
                       autocomplete="email"
                       placeholder="name@culture.gov.sy"
                       required
                       autofocus/>
            </div>
        </label>

        @if (session('success'))
            <div class="p-gutter-sm rounded font-body text-body-sm" role="alert" style="background-color: #e6f4ea; color: #137333; border: 1px solid #b7dfbf;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-gutter-sm rounded bg-error-container text-on-error-container font-body text-body-sm" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <button class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm bg-primary text-on-primary rounded font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change" type="submit">
            <span aria-hidden="true" class="material-symbols-outlined text-title-md">send</span>
            <span data-design-text-token="label-lg">إرسال رمز التحقق</span>
        </button>
    </form>

    <p class="text-center text-body-sm">
        <a class="text-secondary hover:underline inline-flex items-center gap-1" href="{{ route('login') }}">
            <span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
            <span>العودة إلى تسجيل الدخول</span>
        </a>
    </p>

    <footer class="pt-gutter-md border-t border-outline-variant flex items-center justify-center gap-gutter-xs text-on-surface-variant">
        <span aria-hidden="true" class="material-symbols-outlined text-title-md text-secondary">verified_user</span>
        <span class="font-body text-body-sm" data-design-text-token="body-sm">رمز التحقق صالح لمدة 10 دقائق فقط</span>
    </footer>
</main>
</body>
</html>
