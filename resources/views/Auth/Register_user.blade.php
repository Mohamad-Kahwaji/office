<!DOCTYPE html>

<html dir="rtl" lang="ar"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>إنشاء حساب مستخدم</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
<link href="{{ asset('css/Auth/Register.css') }}" rel="stylesheet"/>
<link href="{{ asset('css/theme-moad-hex.css') }}" rel="stylesheet"/>
</head>
<body class="bg-surface text-on-surface font-body min-h-[1024px] flex flex-col justify-center items-center p-gutter-md lg:p-gutter-xl" data-stitch-vh="min-h-[1024px]===min-h-screen">
<main class="w-full max-w-md bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-xl shadow-sm flex flex-col gap-gutter-lg">
<!-- Institutional Logo & Name -->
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
<!-- Login Form -->
<form class="flex flex-col gap-gutter-md" method="POST" action="{{ route('register.post') }}">
    @csrf

    <label class="flex flex-col gap-gutter-xs text-label-md text-on-surface">
        الاسم الكامل
        <input class="rounded border-outline-variant" id="name" name="name" value="{{ old('name') }}" required type="text" />
        @error('name')
            <span class="text-body-sm text-error">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-gutter-xs text-label-md text-on-surface">
        البريد الإلكتروني
        <input class="rounded border-outline-variant" id="email" name="email" value="{{ old('email') }}" required type="email" />
        @error('email')
            <span class="text-body-sm text-error">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-gutter-xs text-label-md text-on-surface">
        كلمة المرور
        <input class="rounded border-outline-variant" id="password" minlength="8" name="password" required type="password" />
        @error('password')
            <span class="text-body-sm text-error">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-gutter-xs text-label-md text-on-surface">
        تأكيد كلمة المرور
        <input class="rounded border-outline-variant" id="password_confirmation" minlength="8" name="password_confirmation" required type="password" />
    </label>

    <button class="w-full py-gutter-sm rounded bg-primary text-on-primary text-label-lg" type="submit">
        إنشاء حساب
    </button>
</form>
<p class="text-center text-body-sm mt-gutter-md"><a class="text-secondary hover:underline" href="Login.html">لديك حساب؟ تسجيل الدخول</a>
</p>
<!-- Security & Backend Integration Notice -->
<footer class="pt-gutter-md border-t border-outline-variant flex items-center justify-center gap-gutter-xs text-on-surface-variant">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-secondary">verified_user</span>
<span class="font-body text-body-sm" data-design-text-token="body-sm">جلسة مشفرة • مهيأة للربط مع Supabase Auth وسجل التدقيق</span>
</footer>
</main>
<script src="Register.js"></script></body></html>
