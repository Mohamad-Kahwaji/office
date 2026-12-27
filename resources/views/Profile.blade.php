<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>الملف الشخصي — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="{{ asset('css/Profile.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/theme-moad-hex.css') }}" rel="stylesheet"/>
</head>
<body>

@php
    $authUser = ($user ?? null)
        ?? auth('superAdmin')->user()
        ?? auth('admin')->user()
        ?? auth('user')->user();

    $roleLabel = match (true) {
        auth('superAdmin')->check() => 'مدير النظام',
        auth('admin')->check()      => 'مشرف',
        default                     => 'مستخدم',
    };

    $userInitials = $authUser?->name
        ? collect(explode(' ', trim($authUser->name)))->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(' ')
        : 'م';
@endphp

<div class="app-shell">
    @include('partials.sidebar', ['style' => 'custom'])

    <div class="main-column">
        <header class="topbar">
            <div class="topbar-start">
                <button aria-label="فتح القائمة الجانبية" class="menu-btn" onclick="toggleSidebar()" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined">menu</span>
                </button>
                <a href="{{ route('index') }}" class="btn btn-outline btn-sm">
                    <span aria-hidden="true" class="material-symbols-outlined">arrow_forward</span>
                    <span>العودة للوحة التحكم</span>
                </a>
            </div>

            <div class="topbar-end">
                <div class="user-cluster">
                    <div class="user-avatar">{{ $userInitials }}</div>
                    <a href="{{ route('profile.edit') }}" class="profile-link active" title="الملف الشخصي">
                        <div class="profile-text">
                            <span class="profile-name">{{ $authUser?->name ?? 'المستخدم' }}</span>
                            <span class="profile-role">{{ $roleLabel }}</span>
                        </div>
                        <span aria-hidden="true" class="material-symbols-outlined">person</span>
                    </a>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn" title="تسجيل الخروج">
                        <span aria-hidden="true" class="material-symbols-outlined">logout</span>
                        <span class="hide-mobile">تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="page-content">
            <section class="page-header">
                <div>
                    <nav aria-label="مسار الصفحة" class="breadcrumb">
                        <a href="{{ route('index') }}">لوحة التحكم</a>
                        <span> / </span>
                        <span>الملف الشخصي</span>
                    </nav>
                    <h1 class="page-title">الملف الشخصي</h1>
                    <p class="page-subtitle">عرض وتحديث بيانات حسابك وكلمة المرور.</p>
                </div>

                <span class="role-badge">
                    <span aria-hidden="true" class="material-symbols-outlined">verified_user</span>
                    <span>{{ $roleLabel }}</span>
                </span>
            </section>

            @if (session('success'))
                <div class="flash-alert alert-success" role="alert">
                    <div class="flash-alert-content">
                        <span aria-hidden="true" class="material-symbols-outlined">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" class="flash-close" onclick="this.parentElement.remove()" aria-label="إغلاق">
                        <span aria-hidden="true" class="material-symbols-outlined">close</span>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="flash-alert alert-error" role="alert">
                    <div class="flash-alert-content">
                        <span aria-hidden="true" class="material-symbols-outlined">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" class="flash-close" onclick="this.parentElement.remove()" aria-label="إغلاق">
                        <span aria-hidden="true" class="material-symbols-outlined">close</span>
                    </button>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" class="profile-form">
                @csrf
                @method('PUT')

                <section class="panel">
                    <div class="panel-header">
                        <h2 class="panel-title">
                            <span aria-hidden="true" class="material-symbols-outlined">badge</span>
                            <span>بيانات الحساب</span>
                        </h2>
                        <span class="panel-hint">الحقول المعلّمة بـ * مطلوبة</span>
                    </div>

                    <div class="panel-body">
                        <div class="form-grid">
                            <label class="form-field">
                                <span class="form-label">الاسم *</span>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    autocomplete="name"
                                    class="form-input"
                                    value="{{ old('name', $authUser?->name) }}"
                                    placeholder="الاسم الكامل"
                                    required
                                />
                                @error('name')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </label>

                            <label class="form-field">
                                <span class="form-label">البريد الإلكتروني *</span>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    dir="ltr"
                                    autocomplete="email"
                                    class="form-input input-ltr"
                                    value="{{ old('email', $authUser?->email) }}"
                                    placeholder="name@example.com"
                                    required
                                />
                                @error('email')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </label>
                        </div>
                    </div>
                </section>

                <section class="panel">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title">
                                <span aria-hidden="true" class="material-symbols-outlined">lock</span>
                                <span>تغيير كلمة المرور</span>
                            </h2>
                            <p class="panel-sub">اترك الحقلين فارغين إذا كنت لا ترغب في تغيير كلمة المرور الحالية.</p>
                        </div>
                    </div>

                    <div class="panel-body">
                        <div class="form-grid">
                            <label class="form-field">
                                <span class="form-label">كلمة المرور الجديدة</span>
                                <div class="password-wrapper">
                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        autocomplete="new-password"
                                        class="form-input has-toggle"
                                        placeholder="8 أحرف على الأقل"
                                    />
                                    <button type="button" class="password-toggle" onclick="togglePassword('password', this)" aria-label="إظهار أو إخفاء كلمة المرور">
                                        <span aria-hidden="true" class="material-symbols-outlined">visibility</span>
                                    </button>
                                </div>
                                @error('password')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </label>

                            <label class="form-field">
                                <span class="form-label">تأكيد كلمة المرور الجديدة</span>
                                <div class="password-wrapper">
                                    <input
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        type="password"
                                        autocomplete="new-password"
                                        class="form-input has-toggle"
                                        placeholder="أعد كتابة كلمة المرور"
                                    />
                                    <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', this)" aria-label="إظهار أو إخفاء تأكيد كلمة المرور">
                                        <span aria-hidden="true" class="material-symbols-outlined">visibility</span>
                                    </button>
                                </div>
                            </label>
                        </div>
                    </div>
                </section>

                <div class="form-actions">
                    <a href="{{ route('index') }}" class="btn btn-outline">رجوع</a>
                    <button type="submit" class="btn btn-primary">
                        <span aria-hidden="true" class="material-symbols-outlined">save</span>
                        <span>حفظ التغييرات</span>
                    </button>
                </div>
            </form>
        </main>
    </div>
</div>

<script>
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
