<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>تعيين كلمة مرور جديدة — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('css/Auth/Login.css') }}"/>
    <link href="{{ asset('css/theme-moad-hex.css') }}" rel="stylesheet"/>
</head>
<body class="bg-surface text-on-surface font-body flex flex-col justify-center items-center p-gutter-md lg:p-gutter-xl" style="min-height: 100vh;">
<main class="w-full max-w-md bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-xl shadow-sm flex flex-col gap-gutter-lg">
    <header class="flex flex-col items-center text-center gap-gutter-sm">
        <div class="w-14 h-14 rounded-lg bg-primary text-on-primary flex items-center justify-center">
            <span aria-hidden="true" class="material-symbols-outlined text-display-lg">key</span>
        </div>
        <div>
            <h1 class="font-headline text-headline-md text-primary" data-design-text-token="headline-md">تعيين كلمة مرور جديدة</h1>
            <p class="font-mono text-mono-sm text-secondary" data-design-text-token="mono-sm">Institutional Culture Hub</p>
        </div>
        <p class="font-body text-body-sm text-on-surface-variant" data-design-text-token="body-sm">
            أدخل رمز التحقق المرسل إلى بريدك الإلكتروني ثم اختر كلمة مرور جديدة
        </p>
    </header>

    @if (session('success'))
        <div class="p-gutter-sm rounded font-body text-body-sm" role="alert" style="background-color: #e6f4ea; color: #137333; border: 1px solid #b7dfbf;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST" class="flex flex-col gap-gutter-md">
        @csrf

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">البريد الإلكتروني المؤسسي</span>
            <div class="relative">
                <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">mail</span>
                <input class="w-full pr-10 pl-gutter-md py-gutter-sm bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface placeholder:text-outline focus:border-secondary focus:ring-1 focus:ring-secondary"
                       id="email"
                       name="email"
                       type="email"
                       value="{{ old('email', $email ?? '') }}"
                       autocomplete="email"
                       required/>
            </div>
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">رمز التحقق (6 أرقام)</span>
            <div class="relative">
                <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">pin</span>
                <input class="w-full pr-10 pl-gutter-md py-gutter-sm bg-surface-container-lowest border border-outline-variant rounded font-mono text-body-md text-on-surface placeholder:text-outline focus:border-secondary focus:ring-1 focus:ring-secondary"
                       id="otp"
                       name="otp"
                       type="text"
                       inputmode="numeric"
                       maxlength="6"
                       pattern="[0-9]{6}"
                       value="{{ old('otp') }}"
                       placeholder="000000"
                       style="letter-spacing: 6px; text-align: center; direction: ltr;"
                       autocomplete="one-time-code"
                       required
                       autofocus/>
            </div>
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">كلمة المرور الجديدة</span>
            <div class="relative">
                <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">lock</span>
                <input autocomplete="new-password"
                       class="w-full pr-10 pl-10 py-gutter-sm bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface placeholder:text-outline focus:border-secondary focus:ring-1 focus:ring-secondary"
                       id="password"
                       name="password"
                       placeholder="8 محارف على الأقل"
                       minlength="8"
                       required
                       type="password"/>
                <button aria-label="إظهار أو إخفاء كلمة المرور" class="absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary" onclick="toggleField('password', 'eye-icon-1')" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm" id="eye-icon-1">visibility</span>
                </button>
            </div>
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">تأكيد كلمة المرور الجديدة</span>
            <div class="relative">
                <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 text-headline-sm">lock_check</span>
                <input autocomplete="new-password"
                       class="w-full pr-10 pl-10 py-gutter-sm bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface placeholder:text-outline focus:border-secondary focus:ring-1 focus:ring-secondary"
                       id="password_confirmation"
                       name="password_confirmation"
                       placeholder="أعد كتابة كلمة المرور"
                       minlength="8"
                       required
                       type="password"/>
                <button aria-label="إظهار أو إخفاء تأكيد كلمة المرور" class="absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary" onclick="toggleField('password_confirmation', 'eye-icon-2')" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm" id="eye-icon-2">visibility</span>
                </button>
            </div>
        </label>

        @if ($errors->any())
            <div class="p-gutter-sm rounded bg-error-container text-on-error-container font-body text-body-sm" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <button class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm bg-primary text-on-primary rounded font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change" type="submit">
            <span aria-hidden="true" class="material-symbols-outlined text-title-md">check_circle</span>
            <span data-design-text-token="label-lg">حفظ كلمة المرور الجديدة</span>
        </button>
    </form>

    <div class="flex items-center justify-between text-body-sm">
        <a class="text-secondary hover:underline" href="{{ route('password.request') }}">لم يصلك الرمز؟ إعادة الإرسال</a>
        <a class="text-on-surface-variant hover:underline" href="{{ route('login') }}">تسجيل الدخول</a>
    </div>

    <footer class="pt-gutter-md border-t border-outline-variant flex items-center justify-center gap-gutter-xs text-on-surface-variant">
        <span aria-hidden="true" class="material-symbols-outlined text-title-md text-secondary">verified_user</span>
        <span class="font-body text-body-sm" data-design-text-token="body-sm">تشفير كامل لرمز التحقق وكلمة المرور</span>
    </footer>
</main>

<script>
    function toggleField(inputId, iconId) {
        var input = document.getElementById(inputId);
        var icon = document.getElementById(iconId);
        if (!input || !icon) return;
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        icon.textContent = show ? 'visibility_off' : 'visibility';
    }

    var otpInput = document.getElementById('otp');
    if (otpInput) {
        otpInput.addEventListener('input', function () {
            otpInput.value = otpInput.value.replace(/[^0-9]/g, '').slice(0, 6);
        });
    }
</script>
</body>
</html>
