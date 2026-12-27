<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>إدارة المشرفين — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="{{ asset('css/ManagementAdmin.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/theme-moad-hex.css') }}" rel="stylesheet"/>
</head>
<body>

@php
    $authUser = auth('superAdmin')->user()
        ?? auth('admin')->user()
        ?? auth('user')->user()
        ?? auth('web')->user();

    $roleLabel = match (true) {
        auth('superAdmin')->check() => 'مدير النظام',
        auth('admin')->check()      => 'مشرف',
        default                     => 'مستخدم',
    };

    $userInitials = $authUser?->name
        ? collect(explode(' ', trim($authUser->name)))->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(' ')
        : 'م';

    $totalAdmins   = $admins->count();
    $blockedAdmins = $admins->where('is_blocked', true)->count();
    $activeAdmins  = $totalAdmins - $blockedAdmins;

    $openCreateModal = $errors->createAdmin->any();

    $successMsg   = session('success');
    $alertVariant = 'alert-success';
    $alertIcon    = 'check_circle';

    if ($successMsg) {
        if (str_contains($successMsg, 'فك الحظر')) {
            $alertVariant = 'alert-success';
            $alertIcon    = 'lock_open';
        } elseif (str_contains($successMsg, 'حظر')) {
            $alertVariant = 'alert-warning';
            $alertIcon    = 'block';
        } elseif (str_contains($successMsg, 'حذف')) {
            $alertVariant = 'alert-danger-soft';
            $alertIcon    = 'delete_sweep';
        } elseif (str_contains($successMsg, 'إنشاء')) {
            $alertVariant = 'alert-success';
            $alertIcon    = 'person_add';
        }
    }
@endphp

<div class="app-shell">
    @include('partials.sidebar', ['style' => 'custom'])

    <div class="main-column">
        <header class="topbar">
            <div class="topbar-start">
                <button aria-label="فتح القائمة الجانبية" class="menu-btn" onclick="toggleSidebar()" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined">menu</span>
                </button>
                <div class="search-box">
                    <span aria-hidden="true" class="material-symbols-outlined">search</span>
                    <input id="global-admin-search"
                           oninput="filterAdmins()"
                           class="search-input"
                           placeholder="ابحث باسم المشرف أو البريد الإلكتروني..."
                           type="search"/>
                </div>
            </div>

            <div class="topbar-end">
                <div class="user-cluster">
                    <div class="user-avatar">{{ $userInitials }}</div>
                    <a href="{{ route('profile.edit') }}" class="profile-link" title="الملف الشخصي">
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
                        <span>إدارة المشرفين</span>
                    </nav>
                    <h1 class="page-title">إدارة المشرفين</h1>
                    <p class="page-subtitle">إنشاء حسابات المشرفين ومراجعة صلاحية دخولهم للمنصة عبر الحظر أو فك الحظر أو الحذف.</p>
                </div>

                <div class="header-actions">
                    <span class="admin-shield-badge">
                        <span aria-hidden="true" class="material-symbols-outlined">admin_panel_settings</span>
                        <span>صلاحيات مدير النظام</span>
                    </span>

                    <button type="button" class="btn-create-admin" onclick="openCreateAdminModal()">
                        <span aria-hidden="true" class="material-symbols-outlined">person_add</span>
                        <span>إنشاء مشرف جديد</span>
                    </button>
                </div>
            </section>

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

            <section class="kpi-grid">
                <article class="kpi-card">
                    <div class="kpi-icon kpi-icon-primary">
                        <span aria-hidden="true" class="material-symbols-outlined">supervisor_account</span>
                    </div>
                    <div class="kpi-meta">
                        <span class="kpi-label">إجمالي المشرفين</span>
                        <span class="kpi-value text-primary">{{ $totalAdmins }}</span>
                    </div>
                </article>

                <article class="kpi-card">
                    <div class="kpi-icon kpi-icon-success">
                        <span aria-hidden="true" class="material-symbols-outlined">verified_user</span>
                    </div>
                    <div class="kpi-meta">
                        <span class="kpi-label">المشرفون النشطون</span>
                        <span class="kpi-value text-success">{{ $activeAdmins }}</span>
                    </div>
                </article>

                <article class="kpi-card">
                    <div class="kpi-icon kpi-icon-danger">
                        <span aria-hidden="true" class="material-symbols-outlined">gpp_bad</span>
                    </div>
                    <div class="kpi-meta">
                        <span class="kpi-label">المشرفون المحظورون</span>
                        <span class="kpi-value text-error">{{ $blockedAdmins }}</span>
                    </div>
                </article>
            </section>

            <section class="panel">
                <div class="table-toolbar">
                    <div class="filter-tabs" role="tablist" aria-label="تصفية حسب حالة المشرف">
                        <button type="button" class="filter-tab active" data-filter="all" onclick="setStatusFilter('all', this)">
                            الكل <span class="tab-count">{{ $totalAdmins }}</span>
                        </button>
                        <button type="button" class="filter-tab" data-filter="active" onclick="setStatusFilter('active', this)">
                            النشطون <span class="tab-count">{{ $activeAdmins }}</span>
                        </button>
                        <button type="button" class="filter-tab" data-filter="blocked" onclick="setStatusFilter('blocked', this)">
                            المحظورون <span class="tab-count">{{ $blockedAdmins }}</span>
                        </button>
                    </div>

                    <span id="visible-admins-count" class="count-pill">
                        عرض {{ $totalAdmins }} من أصل {{ $totalAdmins }} مشرف
                    </span>
                </div>

                <div class="table-wrapper">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th style="width: 6%;">#</th>
                                <th style="width: 26%;">اسم المشرف</th>
                                <th style="width: 26%;">البريد الإلكتروني</th>
                                <th style="width: 12%;">الحالة</th>
                                <th style="width: 12%;">تاريخ الإضافة</th>
                                <th style="width: 18%;">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="admins-table-body">
                            @forelse ($admins as $index => $admin)
                                @php
                                    $isBlocked = (bool) $admin->is_blocked;
                                    $isCurrent = auth('admin')->check() && auth('admin')->id() === $admin->id;
                                @endphp

                                <tr class="user-row {{ $isBlocked ? 'row-blocked' : '' }}"
                                    data-status="{{ $isBlocked ? 'blocked' : 'active' }}">
                                    <td class="mono text-muted">{{ $index + 1 }}</td>

                                    <td>
                                        <div class="user-name-cell">
                                            <span class="admin-name-text">{{ $admin->name }}</span>
                                            @if ($isCurrent)
                                                <span class="self-tag">حسابك</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        <span class="mono text-muted" dir="ltr">{{ $admin->email }}</span>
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

                                    <td class="mono text-muted">
                                        {{ $admin->created_at?->format('Y-m-d') ?? '—' }}
                                    </td>

                                    <td>
                                        @if ($isCurrent)
                                            <span class="text-muted">لا يمكن تعديل حالتك</span>
                                        @else
                                            <div class="actions-group">
                                                <form id="block-admin-form-{{ $admin->id }}"
                                                      action="{{ route('admins.block', $admin->id) }}"
                                                      method="POST"
                                                      class="hidden">
                                                    @csrf
                                                    @method('PATCH')
                                                </form>

                                                <button type="button"
                                                        class="btn-action {{ $isBlocked ? 'btn-unblock' : 'btn-block' }}"
                                                        data-action="{{ $isBlocked ? 'unblock' : 'block' }}"
                                                        data-admin-name="{{ $admin->name }}"
                                                        data-form-id="block-admin-form-{{ $admin->id }}"
                                                        onclick="openConfirmModal(this)">
                                                    <span aria-hidden="true" class="material-symbols-outlined">
                                                        {{ $isBlocked ? 'lock_open' : 'block' }}
                                                    </span>
                                                    <span>{{ $isBlocked ? 'فك الحظر' : 'حظر' }}</span>
                                                </button>

                                                <form id="delete-admin-form-{{ $admin->id }}"
                                                      action="{{ route('admins.destroy', $admin->id) }}"
                                                      method="POST"
                                                      class="hidden">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>

                                                <button type="button"
                                                        class="btn-action btn-delete"
                                                        data-action="delete"
                                                        data-admin-name="{{ $admin->name }}"
                                                        data-form-id="delete-admin-form-{{ $admin->id }}"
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
                                    <td colspan="6" class="empty-cell">
                                        لا يوجد مشرفون مسجلون حالياً. اضغط على <strong>«إنشاء مشرف جديد»</strong> لإضافة أول مشرف.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <p id="admins-empty-filter" class="empty-cell hidden">لا توجد نتائج مطابقة للبحث أو التصفية.</p>
            </section>
        </main>
    </div>
</div>

<!-- Modal 1: إنشاء مشرف جديد -->
<div id="create-admin-modal"
     class="modal-overlay {{ $openCreateModal ? '' : 'hidden' }}"
     onclick="if (event.target.id === 'create-admin-modal') closeCreateAdminModal()">
    <div class="create-admin-card" role="dialog" aria-modal="true" aria-labelledby="create-admin-title">
        <div class="create-modal-header">
            <div class="create-modal-title-wrap">
                <span aria-hidden="true" class="material-symbols-outlined">person_add</span>
                <h2 id="create-admin-title" class="modal-heading">إنشاء حساب مشرف جديد</h2>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeCreateAdminModal()" aria-label="إغلاق">
                <span aria-hidden="true" class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form action="{{ route('admins.store') }}" method="POST" class="create-modal-body">
            @csrf

            <div class="create-form-group">
                <label for="admin-name" class="create-form-label">الاسم الكامل *</label>
                <input id="admin-name"
                       name="name"
                       type="text"
                       class="create-form-input"
                       value="{{ old('name') }}"
                       placeholder="أدخل اسم المشرف"
                       required/>
                @error('name', 'createAdmin')
                    <span class="create-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="create-form-group">
                <label for="admin-email" class="create-form-label">البريد الإلكتروني *</label>
                <input id="admin-email"
                       name="email"
                       type="email"
                       dir="ltr"
                       class="create-form-input"
                       value="{{ old('email') }}"
                       placeholder="admin@example.com"
                       required/>
                @error('email', 'createAdmin')
                    <span class="create-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="create-form-row">
                <div class="create-form-group">
                    <label for="admin-password" class="create-form-label">كلمة المرور *</label>
                    <div class="password-field-wrap">
                        <input id="admin-password"
                               name="password"
                               type="password"
                               class="create-form-input"
                               placeholder="8 أحرف على الأقل"
                               minlength="8"
                               required/>
                        <button type="button" class="toggle-pass-btn" onclick="togglePassword('admin-password', this)" aria-label="إظهار أو إخفاء كلمة المرور">
                            <span aria-hidden="true" class="material-symbols-outlined">visibility</span>
                        </button>
                    </div>
                    @error('password', 'createAdmin')
                        <span class="create-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="create-form-group">
                    <label for="admin-password-confirm" class="create-form-label">تأكيد كلمة المرور *</label>
                    <div class="password-field-wrap">
                        <input id="admin-password-confirm"
                               name="password_confirmation"
                               type="password"
                               class="create-form-input"
                               placeholder="أعد كتابة كلمة المرور"
                               minlength="8"
                               required/>
                        <button type="button" class="toggle-pass-btn" onclick="togglePassword('admin-password-confirm', this)" aria-label="إظهار أو إخفاء تأكيد كلمة المرور">
                            <span aria-hidden="true" class="material-symbols-outlined">visibility</span>
                        </button>
                    </div>
                </div>
            </div>

            <footer class="create-modal-footer">
                <button type="button" class="btn-outline" onclick="closeCreateAdminModal()">إلغاء</button>
                <button type="submit" class="btn-create-admin">
                    <span aria-hidden="true" class="material-symbols-outlined">check</span>
                    <span>حفظ وإنشاء المشرف</span>
                </button>
            </footer>
        </form>
    </div>
</div>

<!-- Modal 2: نافذة التأكيد (حظر / فك حظر / حذف) -->
<div id="confirm-modal-overlay" class="modal-overlay hidden" onclick="handleModalBackdrop(event)">
    <div class="confirm-card" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title">
        <div class="confirm-body">
            <div id="confirm-icon-box" class="confirm-icon-box">
                <span id="confirm-icon" aria-hidden="true" class="material-symbols-outlined">warning</span>
            </div>
            <h2 id="confirm-modal-title" class="confirm-title">تأكيد الإجراء</h2>
            <p id="confirm-modal-message" class="confirm-message"></p>
            <div id="confirm-admin-chip" class="confirm-user-chip"></div>
        </div>
        <footer class="confirm-footer">
            <button type="button" class="btn-outline" onclick="closeConfirmModal()">إلغاء</button>
            <button type="button" id="confirm-submit-btn" class="btn-confirm" onclick="executeConfirmedAction()">تأكيد</button>
        </footer>
    </div>
</div>

<script>
    let activeStatusFilter = 'all';
    let pendingFormId = null;

    function openCreateAdminModal() {
        document.getElementById('create-admin-modal')?.classList.remove('hidden');
        setTimeout(() => document.getElementById('admin-name')?.focus(), 50);
    }

    function closeCreateAdminModal() {
        document.getElementById('create-admin-modal')?.classList.add('hidden');
    }

    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon  = btn.querySelector('.material-symbols-outlined');
        if (!input || !icon) return;
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        icon.textContent = isHidden ? 'visibility_off' : 'visibility';
    }

    function setStatusFilter(status, btn) {
        activeStatusFilter = status;
        document.querySelectorAll('.filter-tab').forEach((t) => t.classList.remove('active'));
        btn.classList.add('active');
        filterAdmins();
    }

    function filterAdmins() {
        const query = (document.getElementById('global-admin-search')?.value || '').trim().toLowerCase();
        const rows  = Array.from(document.querySelectorAll('.user-row'));
        let visible = 0;

        rows.forEach((row) => {
            const matchesStatus = activeStatusFilter === 'all' || row.dataset.status === activeStatusFilter;
            const matchesText   = !query || row.textContent.toLowerCase().includes(query);
            const show = matchesStatus && matchesText;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        const emptyMsg = document.getElementById('admins-empty-filter');
        if (emptyMsg && rows.length > 0) {
            emptyMsg.classList.toggle('hidden', visible > 0);
        }

        const countEl = document.getElementById('visible-admins-count');
        if (countEl) {
            countEl.textContent = `عرض ${visible} من أصل ${rows.length} مشرف`;
        }
    }

    const ACTION_MODALS = {
        block: {
            title: 'تأكيد حظر المشرف',
            message: 'سيتم منع هذا المشرف من الدخول إلى لوحة التحكم وإخراجه من جلسته الحالية فوراً. يمكنك فك الحظر في أي وقت لاحقاً.',
            icon: 'block',
            iconClass: 'icon-box-warning',
            btnText: 'تأكيد الحظر',
            btnClass: 'btn-confirm-warning',
        },
        unblock: {
            title: 'تأكيد فك الحظر عن المشرف',
            message: 'سيستعيد هذا المشرف قدرته على تسجيل الدخول وإدارة المنصة بشكل طبيعي.',
            icon: 'lock_open',
            iconClass: 'icon-box-success',
            btnText: 'تأكيد فك الحظر',
            btnClass: 'btn-confirm-success',
        },
        delete: {
            title: 'تأكيد حذف المشرف نهائياً',
            message: 'هذا الإجراء لا يمكن التراجع عنه، وسيتم حذف حساب المشرف من قاعدة البيانات بشكل دائم.',
            icon: 'delete_forever',
            iconClass: 'icon-box-danger',
            btnText: 'حذف نهائياً',
            btnClass: 'btn-confirm-danger',
        },
    };

    function openConfirmModal(triggerBtn) {
        const actionType = triggerBtn.dataset.action;
        const adminName  = triggerBtn.dataset.adminName;
        pendingFormId    = triggerBtn.dataset.formId;

        const cfg = ACTION_MODALS[actionType];
        if (!cfg) return;

        document.getElementById('confirm-icon-box').className = `confirm-icon-box ${cfg.iconClass}`;
        document.getElementById('confirm-icon').textContent = cfg.icon;
        document.getElementById('confirm-modal-title').textContent = cfg.title;
        document.getElementById('confirm-modal-message').textContent = cfg.message;
        document.getElementById('confirm-admin-chip').textContent = adminName;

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
        if (e.key === 'Escape') {
            closeConfirmModal();
            closeCreateAdminModal();
        }
    });
</script>
</body>
</html>
