<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>الحساب قيد المراجعة — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="{{ asset('css/AccountPending.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/theme-moad-hex.css') }}" rel="stylesheet"/>
</head>
<body class="pending-page">

@php
    $currentUser =$user ?? auth('user')->user();
@endphp

<div class="pending-wrapper">
    <!-- هوية المنصة -->
    <header class="brand-header">
        <div class="brand-logo">
            <span aria-hidden="true" class="material-symbols-outlined">account_balance</span>
        </div>
        <div class="brand-text">
            <span class="brand-title">منصة الثقافة المؤسسية</span>
            <span class="brand-subtitle">Institutional Culture Hub</span>
        </div>
    </header>

    <!-- بطاقة الانتظار -->
    <main class="pending-card">
        <div class="status-header">
            <div class="status-icon-ring">
                <span aria-hidden="true" class="material-symbols-outlined">hourglass_top</span>
            </div>
            <span class="status-badge">
                <span class="status-dot"></span>
                <span>حالة الحساب: معلّق بانتظار موافقة الإدارة</span>
            </span>
        </div>

        <div class="pending-copy">
            <h1 class="pending-title">حسابك قيد المراجعة حالياً</h1>
            <p class="pending-desc">
                تم تسجيل حسابك بنجاح، لكنه لا يملك صلاحيات الوصول إلى أقسام المنصة في الوقت الحالي.
                بمجرد مراجعة طلبك وقبوله من قِبل الإدارة سيتم تفعيل حسابك تلقائياً.
            </p>
        </div>

        <!-- مسار حالة الطلب -->
        <ol class="steps-track" aria-label="مراحل تفعيل الحساب">
            <li class="step-item step-done">
                <span class="step-circle">
                    <span aria-hidden="true" class="material-symbols-outlined">check</span>
                </span>
                <span class="step-label">إنشاء الحساب</span>
            </li>
            <li class="step-connector connector-done" aria-hidden="true"></li>
            <li class="step-item step-current">
                <span class="step-circle">
                    <span aria-hidden="true" class="material-symbols-outlined">schedule</span>
                </span>
                <span class="step-label">مراجعة الإدارة</span>
            </li>
            <li class="step-connector" aria-hidden="true"></li>
            <li class="step-item step-upcoming">
                <span class="step-circle">
                    <span aria-hidden="true" class="material-symbols-outlined">verified_user</span>
                </span>
                <span class="step-label">تفعيل الصلاحيات</span>
            </li>
        </ol>

        <!-- ملخص بيانات الحساب -->
        @if ($currentUser)
            <section class="user-info-card" aria-label="بيانات الحساب المسجّل">
                <div class="user-info-row">
                    <span class="info-label">الاسم</span>
                    <span class="info-value">{{ $currentUser->name }}</span>
                </div>
                <div class="user-info-row">
                    <span class="info-label">البريد الإلكتروني</span>
                    <span class="info-value font-mono ltr-text">{{ $currentUser->email }}</span>
                </div>
                <div class="user-info-row">
                    <span class="info-label">تاريخ التسجيل</span>
                    <span class="info-value font-mono">{{ $currentUser->created_at?->format('Y-m-d') ?? '—' }}</span>
                </div>
            </section>
        @endif

        <!-- أزرار التحكم -->
        <div class="pending-actions">
            <a href="{{ route('account.pending') }}" class="btn btn-primary">
                <span aria-hidden="true" class="material-symbols-outlined">refresh</span>
                <span>تحديث الحالة</span>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn btn-logout">
                    <span aria-hidden="true" class="material-symbols-outlined">logout</span>
                    <span>تسجيل الخروج</span>
                </button>
            </form>
        </div>
    </main>

    <footer class="pending-footer">
        <span>إدارة الثقافة المؤسسية</span>
        <span aria-hidden="true">•</span>
        <span class="font-mono">v2.4 Enterprise</span>
    </footer>
</div>

</body>
</html>
