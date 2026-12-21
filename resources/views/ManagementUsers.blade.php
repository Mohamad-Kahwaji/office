<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>إدارة المستخدمين — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="{{ asset('css/ManagementUser.css') }}" rel="stylesheet"/>
</head>
<body class="bg-surface text-on-surface font-body min-h-screen">

@php
    $authUser = auth('super_admin')->user()
        ?? auth('admin')->user()
        ?? auth('user')->user()
        ?? auth('web')->user();

    $roleLabel = match (true) {
        auth('super_admin')->check() => 'مدير النظام',
        auth('admin')->check()       => 'مشرف',
        default                      => 'مستخدم',
    };

    // تبويب 1: المستخدمون المقبولون في المنصة (إدارة الحظر والحذف)
    $managedUsers = $users->filter(fn ($u) => ($u->status ?? 'accept') === 'accept')->values();
    $totalManaged = $managedUsers->count();
    $blockedUsers = $managedUsers->where('is_blocked', true)->count();
    $activeUsers  = $totalManaged - $blockedUsers;

    // تبويب 2: طلبات تسجيل المستخدمين الجدد (معلّق / مقبول / مرفوض)
    $totalAllUsers = $users->count();
    $pendingUsers  = $users->where('status', 'pending')->count();
    $acceptedUsers = $users->filter(fn ($u) => ($u->status ?? 'accept') === 'accept')->count();
    $rejectedUsers = $users->where('status', 'rejected')->count();

    // تحديد تنسيق وأيقونة رسالة الجلسة + التبويب النشط تلقائياً بعد تنفيذ الإجراء
    $successMsg   = session('success');
    $alertVariant = 'alert-success';
    $alertIcon    = 'check_circle';
    $defaultTab   = request('tab') === 'requests' ? 'requests' : 'manage';

    if ($successMsg) {
        if (str_contains($successMsg, 'قَبول') || str_contains($successMsg, 'قبول')) {
            $alertVariant = 'alert-success';
            $alertIcon    = 'how_to_reg';
            $defaultTab   = 'requests';
        } elseif (str_contains($successMsg, 'رفض')) {
            $alertVariant = 'alert-danger-soft';
            $alertIcon    = 'cancel';
            $defaultTab   = 'requests';
        } elseif (str_contains($successMsg, 'تعليق')) {
            $alertVariant = 'alert-warning';
            $alertIcon    = 'hourglass_top';
            $defaultTab   = 'requests';
        } elseif (str_contains($successMsg, 'فك الحظر')) {
            $alertVariant = 'alert-success';
            $alertIcon    = 'lock_open';
        } elseif (str_contains($successMsg, 'حظر')) {
            $alertVariant = 'alert-warning';
            $alertIcon    = 'block';
        } elseif (str_contains($successMsg, 'حذف')) {
            $alertVariant = 'alert-danger-soft';
            $alertIcon    = 'delete_sweep';
        }
    }
@endphp

<div class="min-h-screen flex flex-col lg:flex-row">
    <div class="fixed inset-0 bg-scrim/50 z-40 hidden lg:hidden" id="sidebar-backdrop" onclick="toggleSidebar()"></div>

    <!-- القائمة الجانبية -->
    <aside class="fixed lg:static inset-y-0 right-0 z-50 w-64 shrink-0 bg-primary text-on-primary min-h-screen flex flex-col justify-between transition-transform duration-surface-enter translate-x-full lg:translate-x-0" id="app-sidebar">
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
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="{{ route('index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">dashboard</span>
                    <span>لوحة التحكم الرئيسية</span>
                </a>
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="{{ route('talent.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">groups</span>
                    <span>بنك الكفاءات</span>
                </a>
                <a class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors font-label text-label-lg" href="{{ route('attachments.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">perm_media</span>
                    <span>الاستوديو الإعلامي</span>
                </a>
                <div class="my-gutter-xs border-t border-primary-container"></div>
                <a aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-secondary text-on-secondary font-label text-label-lg" href="{{ route('users.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">manage_accounts</span>
                    <span>إدارة المستخدمين</span>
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
                    <input id="global-user-search" oninput="filterCurrentTab()" class="w-full pr-10 pl-3 py-2 bg-surface-container-low border border-outline-variant rounded text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:border-secondary focus:ring-secondary" placeholder="ابحث بالاسم أو البريد الإلكتروني..." type="search"/>
                </div>
            </div>

            <div class="flex items-center gap-gutter-md">
                <a href="{{ route('profile.edit') }}"
                   class="inline-flex items-center gap-gutter-sm px-gutter-sm py-gutter-xs rounded border border-outline-variant bg-surface-container-lowest hover:bg-surface-container-low hover:border-secondary transition-colors cursor-pointer"
                   title="الملف الشخصي">
                    <div class="flex flex-col text-right">
                        <span class="font-label text-label-md text-on-surface leading-tight">{{ $authUser?->name ?? 'المستخدم' }}</span>
                        <span class="font-label text-label-sm text-secondary leading-tight">{{ $roleLabel }}</span>
                    </div>
                    <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant text-headline-sm">person</span>
                </a>

                <form action="{{ route('logout') }}" method="POST" class="inline-flex">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded border border-outline-variant text-on-surface-variant hover:bg-error-container hover:text-on-error-container hover:border-error transition-colors font-label text-label-md cursor-pointer" title="تسجيل الخروج">
                        <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">logout</span>
                        <span class="hidden md:inline">تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- المحتوى الرئيسي -->
        <main class="flex-1 p-gutter-md lg:p-gutter-lg max-w-[1440px] w-full mx-auto flex flex-col gap-gutter-lg">
            <!-- العنوان -->
            <section class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
                <div>
                    <nav aria-label="مسار الصفحة" class="font-label text-label-md text-on-surface-variant">
                        <a class="hover:text-secondary" href="{{ route('index') }}">لوحة التحكم</a> / <span>إدارة المستخدمين</span>
                    </nav>
                    <h1 class="font-headline text-headline-lg text-primary">إدارة المستخدمين</h1>
                    <p class="font-body text-body-md text-on-surface-variant">متابعة حسابات المنصة، مراجعة طلبات التسجيل الجديدة، والتحكم بالحظر أو القبول أو الحذف.</p>
                </div>
                <span class="admin-shield-badge">
                    <span aria-hidden="true" class="material-symbols-outlined text-label-lg">verified_user</span>
                    <span>لوحة تحكم الإدارة</span>
                </span>
            </section>

            <!-- شريط التنقل بين الواجهتين (بنفس تصميم التبويبات العلوية) -->
            <nav class="page-tabs-bar" role="tablist" aria-label="أقسام إدارة المستخدمين">
                <button type="button"
                        role="tab"
                        id="tab-btn-manage"
                        aria-selected="{{ $defaultTab === 'manage' ? 'true' : 'false' }}"
                        class="page-tab-btn {{ $defaultTab === 'manage' ? 'active' : '' }}"
                        onclick="switchMainTab('manage')">
                    <span>1. إدارة المستخدمين</span>
                    <span class="page-tab-count">({{ $totalManaged }})</span>
                </button>

                <button type="button"
                        role="tab"
                        id="tab-btn-requests"
                        aria-selected="{{ $defaultTab === 'requests' ? 'true' : 'false' }}"
                        class="page-tab-btn {{ $defaultTab === 'requests' ? 'active' : '' }}"
                        onclick="switchMainTab('requests')">
                    <span>2. طلبات التسجيل الجديدة (المعلّقون)</span>
                    <span class="page-tab-badge {{ $pendingUsers > 0 ? 'has-pending' : '' }}">{{ $pendingUsers }}</span>
                </button>
            </nav>

            <!-- رسائل التنبيه الاحترافية -->
            @if ($successMsg)
                <div class="flash-alert {{ $alertVariant }}" role="alert">
                    <div class="flash-alert-content">
                        <span aria-hidden="true" class="material-symbols-outlined flash-icon">{{ $alertIcon }}</span>
                        <span>{{ $successMsg }}</span>
                    </div>
                    <button type="button" class="flash-close" onclick="this.parentElement.remove()" aria-label="إغلاق التنبيه">
                        <span aria-hidden="true" class="material-symbols-outlined">close</span>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="flash-alert alert-error" role="alert">
                    <div class="flash-alert-content">
                        <span aria-hidden="true" class="material-symbols-outlined flash-icon">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" class="flash-close" onclick="this.parentElement.remove()" aria-label="إغلاق التنبيه">
                        <span aria-hidden="true" class="material-symbols-outlined">close</span>
                    </button>
                </div>
            @endif

            <!-- ===================================================== -->
            <!-- الواجهة الأولى: إدارة المستخدمين (حظر / فك حظر / حذف) -->
            <!-- ===================================================== -->
            <div id="panel-manage" class="tab-panel {{ $defaultTab === 'manage' ? '' : 'hidden' }}">
                <!-- بطاقات الإحصائيات -->
                <section class="kpi-grid">
                    <article class="kpi-card">
                        <div class="kpi-icon kpi-icon-primary">
                            <span aria-hidden="true" class="material-symbols-outlined">group</span>
                        </div>
                        <div class="kpi-meta">
                            <span class="kpi-label">إجمالي المستخدمين المقبولين</span>
                            <span class="kpi-value text-primary">{{ $totalManaged }}</span>
                        </div>
                    </article>

                    <article class="kpi-card">
                        <div class="kpi-icon kpi-icon-success">
                            <span aria-hidden="true" class="material-symbols-outlined">how_to_reg</span>
                        </div>
                        <div class="kpi-meta">
                            <span class="kpi-label">الحسابات النشطة</span>
                            <span class="kpi-value text-success">{{ $activeUsers }}</span>
                        </div>
                    </article>

                    <article class="kpi-card">
                        <div class="kpi-icon kpi-icon-danger">
                            <span aria-hidden="true" class="material-symbols-outlined">person_off</span>
                        </div>
                        <div class="kpi-meta">
                            <span class="kpi-label">الحسابات المحظورة</span>
                            <span class="kpi-value text-error">{{ $blockedUsers }}</span>
                        </div>
                    </article>
                </section>

                <!-- شريط الفلترة وجدول المستخدمين -->
                <section class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden">
                    <div class="table-toolbar">
                        <div class="filter-tabs" role="tablist" aria-label="تصفية حسب حالة الحساب">
                            <button type="button" class="filter-tab manage-filter-tab active" data-filter="all" onclick="setManageFilter('all', this)">
                                الكل <span class="tab-count">{{ $totalManaged }}</span>
                            </button>
                            <button type="button" class="filter-tab manage-filter-tab" data-filter="active" onclick="setManageFilter('active', this)">
                                النشطون <span class="tab-count">{{ $activeUsers }}</span>
                            </button>
                            <button type="button" class="filter-tab manage-filter-tab" data-filter="blocked" onclick="setManageFilter('blocked', this)">
                                المحظورون <span class="tab-count">{{ $blockedUsers }}</span>
                            </button>
                        </div>

                        <span id="visible-users-count" class="count-pill">
                            عرض {{ $totalManaged }} من أصل {{ $totalManaged }} مستخدم
                        </span>
                    </div>

                    <div class="table-wrapper">
                        <table class="users-table">
                            <thead>
                                <tr>
                                    <th style="width: 6%;">#</th>
                                    <th style="width: 26%;">اسم المستخدم</th>
                                    <th style="width: 26%;">البريد الإلكتروني</th>
                                    <th style="width: 12%;">الحالة</th>
                                    <th style="width: 12%;">تاريخ التسجيل</th>
                                    <th style="width: 18%;">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody id="users-table-body">
                                @forelse ($managedUsers as $index => $user)
                                    @php
                                        $isBlocked = (bool) $user->is_blocked;
                                        $isCurrent = $authUser && ($authUser->id === $user->id) && ($authUser->getTable() === $user->getTable());
                                    @endphp

                                    <tr class="user-row manage-user-row {{ $isBlocked ? 'row-blocked' : '' }}"
                                        data-status="{{ $isBlocked ? 'blocked' : 'active' }}">
                                        <td class="font-mono text-body-sm text-on-surface-variant">{{ $index + 1 }}</td>

                                        <td>
                                            <div class="user-name-cell">
                                                <span class="font-label text-on-surface font-semibold">{{ $user->name }}</span>
                                                @if ($isCurrent)
                                                    <span class="self-tag">حسابك</span>
                                                @endif
                                            </div>
                                        </td>

                                        <td>
                                            <span class="font-mono text-body-sm text-on-surface-variant" dir="ltr">
                                                {{ $user->email }}
                                            </span>
                                        </td>

                                        <td>
                                            @if ($isBlocked)
                                                <span class="status-badge status-blocked">
                                                    <span aria-hidden="true" class="material-symbols-outlined">block</span>
                                                    <span>محظور</span>
                                                </span>
                                            @else
                                                <span class="status-badge status-active">
                                                    <span aria-hidden="true" class="material-symbols-outlined">check_circle</span>
                                                    <span>نشط</span>
                                                </span>
                                            @endif
                                        </td>

                                        <td class="font-mono text-body-sm text-on-surface-variant">
                                            {{ $user->created_at?->format('Y-m-d') ?? '—' }}
                                        </td>

                                        <td>
                                            @if ($isCurrent)
                                                <span class="text-body-sm text-on-surface-variant">لا يمكن تعديل حالتك</span>
                                            @else
                                                <div class="actions-group">
                                                    <form id="block-form-{{ $user->id }}"
                                                          action="{{ route('users.block', $user->id) }}"
                                                          method="POST"
                                                          class="hidden">
                                                        @csrf
                                                        @method('PATCH')
                                                    </form>

                                                    <button type="button"
                                                            class="btn-action {{ $isBlocked ? 'btn-unblock' : 'btn-block' }}"
                                                            data-action="{{ $isBlocked ? 'unblock' : 'block' }}"
                                                            data-user-name="{{ $user->name }}"
                                                            data-form-id="block-form-{{ $user->id }}"
                                                            onclick="openConfirmModal(this)">
                                                        <span aria-hidden="true" class="material-symbols-outlined">
                                                            {{ $isBlocked ? 'lock_open' : 'block' }}
                                                        </span>
                                                        <span>{{ $isBlocked ? 'فك الحظر' : 'حظر' }}</span>
                                                    </button>

                                                    <form id="delete-form-{{ $user->id }}"
                                                          action="{{ route('users.destroy', $user->id) }}"
                                                          method="POST"
                                                          class="hidden">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>

                                                    <button type="button"
                                                            class="btn-action btn-delete"
                                                            data-action="delete"
                                                            data-user-name="{{ $user->name }}"
                                                            data-form-id="delete-form-{{ $user->id }}"
                                                            onclick="openConfirmModal(this)">
                                                        <span aria-hidden="true" class="material-symbols-outlined">delete</span>
                                                        <span>حذف</span>
                                                    </button>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="empty-cell">لا يوجد مستخدمون مقبولون حالياً.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <p id="users-empty-filter" class="empty-cell hidden">لا توجد نتائج مطابقة للبحث أو التصفية.</p>
                </section>
            </div>

            <!-- =========================================================== -->
            <!-- الواجهة الثانية: طلبات التسجيل الجديدة (قبول / تعليق / رفض) -->
            <!-- =========================================================== -->
            <div id="panel-requests" class="tab-panel {{ $defaultTab === 'requests' ? '' : 'hidden' }}">
                <!-- بطاقات إحصائيات الطلبات -->
                <section class="kpi-grid kpi-grid-4">
                    <article class="kpi-card">
                        <div class="kpi-icon kpi-icon-warning">
                            <span aria-hidden="true" class="material-symbols-outlined">hourglass_top</span>
                        </div>
                        <div class="kpi-meta">
                            <span class="kpi-label">بانتظار الموافقة (معلّق)</span>
                            <span class="kpi-value text-warning">{{ $pendingUsers }}</span>
                        </div>
                    </article>

                    <article class="kpi-card">
                        <div class="kpi-icon kpi-icon-success">
                            <span aria-hidden="true" class="material-symbols-outlined">how_to_reg</span>
                        </div>
                        <div class="kpi-meta">
                            <span class="kpi-label">المقبولون</span>
                            <span class="kpi-value text-success">{{ $acceptedUsers }}</span>
                        </div>
                    </article>

                    <article class="kpi-card">
                        <div class="kpi-icon kpi-icon-danger">
                            <span aria-hidden="true" class="material-symbols-outlined">person_cancel</span>
                        </div>
                        <div class="kpi-meta">
                            <span class="kpi-label">المرفوضون</span>
                            <span class="kpi-value text-error">{{ $rejectedUsers }}</span>
                        </div>
                    </article>

                    <article class="kpi-card">
                        <div class="kpi-icon kpi-icon-primary">
                            <span aria-hidden="true" class="material-symbols-outlined">group</span>
                        </div>
                        <div class="kpi-meta">
                            <span class="kpi-label">إجمالي المسجّلين</span>
                            <span class="kpi-value text-primary">{{ $totalAllUsers }}</span>
                        </div>
                    </article>
                </section>

                <!-- جدول طلبات التسجيل -->
                <section class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden">
                    <div class="table-toolbar">
                        <div class="filter-tabs" role="tablist" aria-label="تصفية حسب حالة الطلب">
                            <button type="button" class="filter-tab request-filter-tab active" data-filter="pending" onclick="setRequestFilter('pending', this)">
                                المعلّقون <span class="tab-count">{{ $pendingUsers }}</span>
                            </button>
                            <button type="button" class="filter-tab request-filter-tab" data-filter="accept" onclick="setRequestFilter('accept', this)">
                                المقبولون <span class="tab-count">{{ $acceptedUsers }}</span>
                            </button>
                            <button type="button" class="filter-tab request-filter-tab" data-filter="rejected" onclick="setRequestFilter('rejected', this)">
                                المرفوضون <span class="tab-count">{{ $rejectedUsers }}</span>
                            </button>
                            <button type="button" class="filter-tab request-filter-tab" data-filter="all" onclick="setRequestFilter('all', this)">
                                الكل <span class="tab-count">{{ $totalAllUsers }}</span>
                            </button>
                        </div>

                        <span id="visible-requests-count" class="count-pill">
                            عرض {{ $pendingUsers }} من أصل {{ $totalAllUsers }} مستخدم
                        </span>
                    </div>

                    <div class="table-wrapper">
                        <table class="users-table">
                            <thead>
                                <tr>
                                    <th style="width: 6%;">#</th>
                                    <th style="width: 24%;">اسم المستخدم</th>
                                    <th style="width: 24%;">البريد الإلكتروني</th>
                                    <th style="width: 13%;">حالة الطلب</th>
                                    <th style="width: 11%;">تاريخ التسجيل</th>
                                    <th style="width: 22%;">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody id="requests-table-body">
                                @forelse ($users as $index => $user)
                                    @php
                                        $reqStatus = $user->status ?? 'accept';
                                        $rowClass = match ($reqStatus) {
                                            'pending'  => 'row-pending',
                                            'rejected' => 'row-rejected',
                                            default    => '',
                                        };
                                    @endphp

                                    <tr class="user-row request-user-row {{ $rowClass }}"
                                        data-status="{{ $reqStatus }}">
                                        <td class="font-mono text-body-sm text-on-surface-variant">{{ $index + 1 }}</td>

                                        <td>
                                            <div class="user-name-cell">
                                                <span class="font-label text-on-surface font-semibold">{{ $user->name }}</span>
                                                @if ($reqStatus === 'pending')
                                                    <span class="no-perm-tag">بدون صلاحيات</span>
                                                @endif
                                            </div>
                                        </td>

                                        <td>
                                            <span class="font-mono text-body-sm text-on-surface-variant" dir="ltr">
                                                {{ $user->email }}
                                            </span>
                                        </td>

                                        <td>
                                            @if ($reqStatus === 'accept')
                                                <span class="status-badge status-active">
                                                    <span aria-hidden="true" class="material-symbols-outlined">check_circle</span>
                                                    <span>مقبول</span>
                                                </span>
                                            @elseif ($reqStatus === 'rejected')
                                                <span class="status-badge status-blocked">
                                                    <span aria-hidden="true" class="material-symbols-outlined">cancel</span>
                                                    <span>مرفوض</span>
                                                </span>
                                            @else
                                                <span class="status-badge status-pending">
                                                    <span aria-hidden="true" class="material-symbols-outlined">hourglass_top</span>
                                                    <span>معلّق</span>
                                                </span>
                                            @endif
                                        </td>

                                        <td class="font-mono text-body-sm text-on-surface-variant">
                                            {{ $user->created_at?->format('Y-m-d') ?? '—' }}
                                        </td>

                                        <td>
                                            <div class="actions-group">
                                                @if ($reqStatus !== 'accept')
                                                    <form id="accept-form-{{ $user->id }}"
                                                          action="{{ route('users.status.accept', $user->id) }}"
                                                          method="POST"
                                                          class="hidden">
                                                        @csrf
                                                        @method('PATCH')
                                                    </form>
                                                    <button type="button"
                                                            class="btn-action btn-accept"
                                                            data-action="accept"
                                                            data-user-name="{{ $user->name }}"
                                                            data-form-id="accept-form-{{ $user->id }}"
                                                            onclick="openConfirmModal(this)">
                                                        <span aria-hidden="true" class="material-symbols-outlined">check_circle</span>
                                                        <span>قبول</span>
                                                    </button>
                                                @endif

                                                @if ($reqStatus !== 'pending')
                                                    <form id="pending-form-{{ $user->id }}"
                                                          action="{{ route('users.status.pending', $user->id) }}"
                                                          method="POST"
                                                          class="hidden">
                                                        @csrf
                                                        @method('PATCH')
                                                    </form>
                                                    <button type="button"
                                                            class="btn-action btn-pending"
                                                            data-action="pending"
                                                            data-user-name="{{ $user->name }}"
                                                            data-form-id="pending-form-{{ $user->id }}"
                                                            onclick="openConfirmModal(this)">
                                                        <span aria-hidden="true" class="material-symbols-outlined">hourglass_top</span>
                                                        <span>تعليق</span>
                                                    </button>
                                                @endif

                                                @if ($reqStatus !== 'rejected')
                                                    <form id="reject-form-{{ $user->id }}"
                                                          action="{{ route('users.status.rejected', $user->id) }}"
                                                          method="POST"
                                                          class="hidden">
                                                        @csrf
                                                        @method('PATCH')
                                                    </form>
                                                    <button type="button"
                                                            class="btn-action btn-reject"
                                                            data-action="rejected"
                                                            data-user-name="{{ $user->name }}"
                                                            data-form-id="reject-form-{{ $user->id }}"
                                                            onclick="openConfirmModal(this)">
                                                        <span aria-hidden="true" class="material-symbols-outlined">cancel</span>
                                                        <span>رفض</span>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="empty-cell">لا توجد طلبات مسجلة حالياً.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <p id="requests-empty-filter" class="empty-cell hidden">لا توجد طلبات في هذا القسم حالياً.</p>
                </section>
            </div>
        </main>
    </div>
</div>

<!-- نافذة التأكيد المخصصة الموحدة لكل الإجراءات -->
<div id="confirm-modal-overlay" class="modal-overlay hidden" onclick="handleModalBackdrop(event)">
    <div class="confirm-card" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title">
        <div class="confirm-body">
            <div id="confirm-icon-box" class="confirm-icon-box">
                <span id="confirm-icon" aria-hidden="true" class="material-symbols-outlined">warning</span>
            </div>
            <h2 id="confirm-modal-title" class="font-headline text-headline-sm text-primary">تأكيد الإجراء</h2>
            <p id="confirm-modal-message" class="font-body text-body-md text-on-surface-variant"></p>
            <div id="confirm-user-chip" class="confirm-user-chip"></div>
        </div>
        <footer class="confirm-footer">
            <button type="button" class="btn-outline" onclick="closeConfirmModal()">إلغاء</button>
            <button type="button" id="confirm-submit-btn" class="btn-confirm" onclick="executeConfirmedAction()">تأكيد</button>
        </footer>
    </div>
</div>

<script>
    let currentMainTab = '{{ $defaultTab }}';
    let manageFilter   = 'all';
    let requestFilter  = 'pending';
    let pendingFormId  = null;

    function toggleSidebar() {
        const sidebar = document.getElementById('app-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('translate-x-full');
        backdrop.classList.toggle('hidden');
    }

    // التنقل بين الواجهتين (التبويب العلوي)
    function switchMainTab(tabName) {
        currentMainTab = tabName;

        const managePanel   = document.getElementById('panel-manage');
        const requestsPanel = document.getElementById('panel-requests');
        const manageBtn     = document.getElementById('tab-btn-manage');
        const requestsBtn   = document.getElementById('tab-btn-requests');

        const isManage = tabName === 'manage';

        managePanel.classList.toggle('hidden', !isManage);
        requestsPanel.classList.toggle('hidden', isManage);

        manageBtn.classList.toggle('active', isManage);
        manageBtn.setAttribute('aria-selected', isManage ? 'true' : 'false');

        requestsBtn.classList.toggle('active', !isManage);
        requestsBtn.setAttribute('aria-selected', !isManage ? 'true' : 'false');

        filterCurrentTab();
    }

    function filterCurrentTab() {
        if (currentMainTab === 'manage') {
            filterManageUsers();
        } else {
            filterRequestUsers();
        }
    }

    // فلترة الواجهة الأولى (إدارة المستخدمين)
    function setManageFilter(status, btn) {
        manageFilter = status;
        document.querySelectorAll('.manage-filter-tab').forEach((t) => t.classList.remove('active'));
        btn.classList.add('active');
        filterManageUsers();
    }

    function filterManageUsers() {
        const query = (document.getElementById('global-user-search')?.value || '').trim().toLowerCase();
        const rows = Array.from(document.querySelectorAll('.manage-user-row'));
        let visible = 0;

        rows.forEach((row) => {
            const matchesStatus = manageFilter === 'all' || row.dataset.status === manageFilter;
            const matchesText = !query || row.textContent.toLowerCase().includes(query);
            const show = matchesStatus && matchesText;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        const emptyMsg = document.getElementById('users-empty-filter');
        if (emptyMsg && rows.length > 0) {
            emptyMsg.classList.toggle('hidden', visible > 0);
        }

        const countEl = document.getElementById('visible-users-count');
        if (countEl) {
            countEl.textContent = `عرض ${visible} من أصل ${rows.length} مستخدم`;
        }
    }

    // فلترة الواجهة الثانية (طلبات التسجيل)
    function setRequestFilter(status, btn) {
        requestFilter = status;
        document.querySelectorAll('.request-filter-tab').forEach((t) => t.classList.remove('active'));
        btn.classList.add('active');
        filterRequestUsers();
    }

    function filterRequestUsers() {
        const query = (document.getElementById('global-user-search')?.value || '').trim().toLowerCase();
        const rows = Array.from(document.querySelectorAll('.request-user-row'));
        let visible = 0;

        rows.forEach((row) => {
            const matchesStatus = requestFilter === 'all' || row.dataset.status === requestFilter;
            const matchesText = !query || row.textContent.toLowerCase().includes(query);
            const show = matchesStatus && matchesText;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        const emptyMsg = document.getElementById('requests-empty-filter');
        if (emptyMsg && rows.length > 0) {
            emptyMsg.classList.toggle('hidden', visible > 0);
        }

        const countEl = document.getElementById('visible-requests-count');
        if (countEl) {
            countEl.textContent = `عرض ${visible} من أصل ${rows.length} مستخدم`;
        }
    }

    // إعدادات نافذة التأكيد المخصصة لكل الإجراءات
    const ACTION_MODALS = {
        block: {
            title: 'تأكيد حظر المستخدم',
            message: 'سيتم منع هذا المستخدم من الدخول إلى المنصة وإخراجه من جلسته الحالية فوراً. يمكنك فك الحظر في أي وقت لاحقاً.',
            icon: 'block',
            iconClass: 'icon-box-warning',
            btnText: 'تأكيد الحظر',
            btnClass: 'btn-confirm-warning',
        },
        unblock: {
            title: 'تأكيد فك الحظر',
            message: 'سيستعيد هذا المستخدم قدرته على تسجيل الدخول واستخدام المنصة بشكل طبيعي.',
            icon: 'lock_open',
            iconClass: 'icon-box-success',
            btnText: 'تأكيد فك الحظر',
            btnClass: 'btn-confirm-success',
        },
        delete: {
            title: 'تأكيد حذف المستخدم نهائياً',
            message: 'هذا الإجراء لا يمكن التراجع عنه، وسيتم حذف حساب المستخدم من قاعدة البيانات بشكل دائم.',
            icon: 'delete_forever',
            iconClass: 'icon-box-danger',
            btnText: 'حذف نهائياً',
            btnClass: 'btn-confirm-danger',
        },
        accept: {
            title: 'تأكيد قبول المستخدم',
            message: 'سيتم تفعيل حساب هذا المستخدم ومنحه صلاحية الدخول للمنصة ونقله لقائمة المستخدمين المقبولين.',
            icon: 'how_to_reg',
            iconClass: 'icon-box-success',
            btnText: 'تأكيد القبول',
            btnClass: 'btn-confirm-success',
        },
        pending: {
            title: 'تأكيد تعليق الحساب',
            message: 'سيتم تعليق حساب المستخدم وسحب صلاحياته مؤقتاً وإعادته لقائمة الانتظار.',
            icon: 'hourglass_top',
            iconClass: 'icon-box-warning',
            btnText: 'تأكيد التعليق',
            btnClass: 'btn-confirm-warning',
        },
        rejected: {
            title: 'تأكيد رفض المستخدم',
            message: 'سيتم رفض طلب هذا المستخدم ومنعه من استخدام المنصة. يمكنك تعديل القرار لاحقاً.',
            icon: 'person_cancel',
            iconClass: 'icon-box-danger',
            btnText: 'تأكيد الرفض',
            btnClass: 'btn-confirm-danger',
        },
    };

    function openConfirmModal(triggerBtn) {
        const actionType = triggerBtn.dataset.action;
        const userName = triggerBtn.dataset.userName;
        pendingFormId = triggerBtn.dataset.formId;

        const cfg = ACTION_MODALS[actionType];
        if (!cfg) return;

        document.getElementById('confirm-icon-box').className = `confirm-icon-box ${cfg.iconClass}`;
        document.getElementById('confirm-icon').textContent = cfg.icon;
        document.getElementById('confirm-modal-title').textContent = cfg.title;
        document.getElementById('confirm-modal-message').textContent = cfg.message;
        document.getElementById('confirm-user-chip').textContent = userName;

        const submitBtn = document.getElementById('confirm-submit-btn');
        submitBtn.className = `btn-confirm ${cfg.btnClass}`;
        submitBtn.textContent = cfg.btnText;

        document.getElementById('confirm-modal-overlay').classList.remove('hidden');
    }

    function closeConfirmModal() {
        pendingFormId = null;
        document.getElementById('confirm-modal-overlay').classList.add('hidden');
    }

    function executeConfirmedAction() {
        if (!pendingFormId) return;
        const form = document.getElementById(pendingFormId);
        if (form) form.submit();
    }

    function handleModalBackdrop(event) {
        if (event.target.id === 'confirm-modal-overlay') {
            closeConfirmModal();
        }
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeConfirmModal();
    });

    // تهيئة الفلاتر عند تحميل الصفحة
    document.addEventListener('DOMContentLoaded', () => {
        filterManageUsers();
        filterRequestUsers();
    });
</script>
</body>
</html>
