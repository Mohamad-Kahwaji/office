<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>الأدوار والصلاحيات — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="{{ asset('css/RolesPermissions.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/theme-moad-hex.css') }}" rel="stylesheet"/>
</head>
<body>

@php
    $authUser = auth('superAdmin')->user()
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

    $moduleLabels = [
        'talent'      => ['title' => 'بنك الكفاءات',            'icon' => 'groups'],
        'projects'    => ['title' => 'بنك المشاريع',            'icon' => 'folder_managed'],
        'programs'    => ['title' => 'بنك البرامج (الملفات)',   'icon' => 'description'],
        'reports'     => ['title' => 'تقارير العمل الشهرية',    'icon' => 'assessment'],
        'attachments' => ['title' => 'الاستوديو الإعلامي',      'icon' => 'perm_media'],
        'tasks'       => ['title' => 'إدارة المهام',            'icon' => 'task_alt'],
        'users'       => ['title' => 'إدارة المستخدمين',        'icon' => 'manage_accounts'],
    ];

    $permLabels = [
        'talent.view'        => 'عرض الكفاءات',
        'talent.create'      => 'إضافة كفاءة',
        'talent.edit'        => 'تعديل كفاءة',
        'talent.status'      => 'تغيير حالة المرشح',

        'projects.view'      => 'عرض المشاريع والبرامج',
        'projects.create'    => 'إضافة مشروع',
        'projects.edit'      => 'تعديل مشروع',
        'projects.archive'   => 'أرشفة / استعادة مشروع',
        'projects.delete'    => 'حذف مشروع',

        'programs.create'    => 'إضافة ملف برنامج',
        'programs.edit'      => 'تعديل ملف برنامج',
        'programs.delete'    => 'حذف ملف برنامج',

        'reports.view'       => 'عرض التقارير',
        'reports.create'     => 'إنشاء تقرير جديد',
        'reports.edit'       => 'تعديل التقرير وعناصره',
        'reports.approve'    => 'اعتماد التقرير / إعادته لمسودة',
        'reports.delete'     => 'حذف تقرير',
        'reports.export'     => 'تصدير Excel',

        'attachments.view'   => 'عرض المرفقات',
        'attachments.create' => 'إضافة مرفق',
        'attachments.edit'   => 'تعديل مرفق',
        'attachments.delete' => 'حذف مرفق',

        'tasks.view'         => 'عرض المهام الموكلة',
        'tasks.status'       => 'تحديث حالة المهمة',

        'users.view'         => 'عرض المستخدمين والطلبات',
        'users.status'       => 'قبول / تعليق / رفض الطلبات',
        'users.block'        => 'حظر / فك حظر المستخدمين',
        'users.delete'       => 'حذف المستخدمين',
    ];

    $groupPermissions = function ($collection) {
        return $collection->groupBy(fn ($p) => explode('.', $p->name)[0] ?? 'other');
    };

    $groupedAdminPerms = $groupPermissions($adminPermissions);
    $groupedUserPerms  = $groupPermissions($userPermissions);

    $adminsWithRoleCount = $admins->filter(fn ($a) => $a->roles->isNotEmpty())->count();
    $usersWithRoleCount  = $users->filter(fn ($u) => $u->roles->isNotEmpty())->count();

    $openCreateModal = $errors->createRole->any();
    $openEditModal   = $errors->editRole->any();
    $oldCreateGuard  = old('guard_name', 'admin');
    $oldEditGuard    = old('_edit_role_guard', 'admin');
    $oldCreatePerms  = (array) old('permissions', []);
    $oldEditPerms    = $openEditModal ? (array) old('permissions', []) : [];
@endphp

<div class="app-shell">
    @include('partials.sidebar', ['style' => 'custom'])

    <div class="main-column">
        <!-- الشريط العلوي -->
        <header class="topbar">
            <div class="topbar-start">
                <button aria-label="فتح القائمة الجانبية" class="menu-btn" onclick="toggleSidebar()" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined">menu</span>
                </button>
                <div class="search-box">
                    <span aria-hidden="true" class="material-symbols-outlined">search</span>
                    <input id="roles-global-search"
                           oninput="filterActiveTab()"
                           class="search-input"
                           placeholder="ابحث باسم الدور أو الحساب أو الصلاحية..."
                           type="search"/>
                </div>
            </div>

            <div class="topbar-end">
                <div class="user-cluster">
                    <div class="user-avatar">{{ $userInitials }}</div>
                    <a href="{{ route('profile.edit') }}" class="profile-link" title="الملف الشخصي">
                        <div class="profile-text">
                            <span class="profile-name">{{ $authUser?->name ?? 'مدير النظام' }}</span>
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

        <!-- المحتوى الرئيسي -->
        <main class="page-content">
            <!-- ترويسة الصفحة -->
            <section class="page-header">
                <div>
                    <nav aria-label="مسار الصفحة" class="breadcrumb">
                        <a href="{{ route('index') }}">لوحة التحكم</a>
                        <span> / </span>
                        <span>الأدوار والصلاحيات</span>
                    </nav>
                    <h1 class="page-title">الأدوار والصلاحيات</h1>
                    <p class="page-subtitle">إنشاء وتعديل أدوار المشرفين والمستخدمين وتحديد الصلاحيات الدقيقة لكل غارد وتوزيعها على الحسابات.</p>
                </div>

                <div class="header-actions">
                    <span class="guard-shield-badge">
                        <span aria-hidden="true" class="material-symbols-outlined">verified_user</span>
                        <span>مدير النظام: صلاحيات كاملة تلقائياً</span>
                    </span>

                    <button type="button" class="btn btn-primary" onclick="openCreateRoleModal()">
                        <span aria-hidden="true" class="material-symbols-outlined">add_moderator</span>
                        <span>إنشاء دور جديد</span>
                    </button>
                </div>
            </section>

            <!-- رسائل التنبيه -->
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

            @if ($errors->any())
                <div class="flash-alert alert-error" role="alert">
                    <div class="flash-alert-content">
                        <span aria-hidden="true" class="material-symbols-outlined">error</span>
                        <div>
                            @foreach ($errors->all() as $err)
                                <div>{{ $err }}</div>
                            @endforeach
                        </div>
                    </div>
                    <button type="button" class="flash-close" onclick="this.parentElement.remove()" aria-label="إغلاق">
                        <span aria-hidden="true" class="material-symbols-outlined">close</span>
                    </button>
                </div>
            @endif

            <!-- بطاقات الإحصائيات -->
            <section class="kpi-grid">
                <article class="kpi-card">
                    <div class="kpi-icon kpi-icon-primary">
                        <span aria-hidden="true" class="material-symbols-outlined">admin_panel_settings</span>
                    </div>
                    <div class="kpi-meta">
                        <span class="kpi-label">أدوار المشرفين (admin)</span>
                        <span class="kpi-value text-primary">{{ $adminRoles->count() }}</span>
                    </div>
                </article>

                <article class="kpi-card">
                    <div class="kpi-icon kpi-icon-secondary">
                        <span aria-hidden="true" class="material-symbols-outlined">badge</span>
                    </div>
                    <div class="kpi-meta">
                        <span class="kpi-label">أدوار المستخدمين (user)</span>
                        <span class="kpi-value text-secondary">{{ $userRoles->count() }}</span>
                    </div>
                </article>

                <article class="kpi-card">
                    <div class="kpi-icon kpi-icon-success">
                        <span aria-hidden="true" class="material-symbols-outlined">supervisor_account</span>
                    </div>
                    <div class="kpi-meta">
                        <span class="kpi-label">مشرفون بدور مُسند</span>
                        <span class="kpi-value text-success">{{ $adminsWithRoleCount }} <small class="kpi-sub">/ {{ $admins->count() }}</small></span>
                    </div>
                </article>

                <article class="kpi-card">
                    <div class="kpi-icon kpi-icon-warning">
                        <span aria-hidden="true" class="material-symbols-outlined">group</span>
                    </div>
                    <div class="kpi-meta">
                        <span class="kpi-label">مستخدمون بدور مُسند</span>
                        <span class="kpi-value text-warning">{{ $usersWithRoleCount }} <small class="kpi-sub">/ {{ $users->count() }}</small></span>
                    </div>
                </article>
            </section>

            <!-- شريط التبويبات الأربعة -->
            <nav class="tabs-bar" role="tablist" aria-label="أقسام الأدوار والصلاحيات">
                <button type="button" role="tab" class="tab-btn active" data-tab="admin-roles" onclick="switchTab('admin-roles', this)">
                    <span>1. أدوار المشرفين</span>
                    <span class="tab-badge">{{ $adminRoles->count() }}</span>
                </button>
                <button type="button" role="tab" class="tab-btn" data-tab="user-roles" onclick="switchTab('user-roles', this)">
                    <span>2. أدوار المستخدمين</span>
                    <span class="tab-badge">{{ $userRoles->count() }}</span>
                </button>
                <button type="button" role="tab" class="tab-btn" data-tab="assign-admins" onclick="switchTab('assign-admins', this)">
                    <span>3. توزيع أدوار المشرفين</span>
                    <span class="tab-badge">{{ $admins->count() }}</span>
                </button>
                <button type="button" role="tab" class="tab-btn" data-tab="assign-users" onclick="switchTab('assign-users', this)">
                    <span>4. توزيع أدوار المستخدمين</span>
                    <span class="tab-badge">{{ $users->count() }}</span>
                </button>
            </nav>

            <!-- ===================================================== -->
            <!-- التبويب 1: أدوار المشرفين (guard: admin)               -->
            <!-- ===================================================== -->
            <section id="panel-admin-roles" class="tab-panel">
                <div class="section-bar">
                    <div>
                        <h2 class="section-title">أدوار غارد المشرفين (<span class="mono">admin</span>)</h2>
                        <p class="section-sub">تتحكم بما يستطيع المشرف رؤيته أو تنفيذه داخل المنصة وإدارة المستخدمين.</p>
                    </div>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="openCreateRoleModal('admin')">
                        <span aria-hidden="true" class="material-symbols-outlined">add</span>
                        <span>إضافة دور مشرف</span>
                    </button>
                </div>

                <div class="roles-grid">
                    @forelse ($adminRoles as $role)
                        @php $rolePermNames = $role->permissions->pluck('name')->values()->all(); @endphp
                        <article class="role-card searchable-item">
                            <div>
                                <div class="role-card-header">
                                    <div>
                                        <h3 class="role-name">{{ $role->name }}</h3>
                                        <span class="guard-pill guard-admin">غارد: admin</span>
                                    </div>
                                    <span class="perm-count-pill">{{ count($rolePermNames) }} / {{ $adminPermissions->count() }} صلاحية</span>
                                </div>

                                <div class="perms-chips">
                                    @forelse ($role->permissions->take(10) as $perm)
                                        <span class="perm-chip">{{ $permLabels[$perm->name] ?? $perm->name }}</span>
                                    @empty
                                        <span class="text-muted">لا توجد صلاحيات مضافة لهذا الدور بعد.</span>
                                    @endforelse
                                    @if ($role->permissions->count() > 10)
                                        <span class="perm-chip perm-chip-more">+{{ $role->permissions->count() - 10 }} أخرى</span>
                                    @endif
                                </div>
                            </div>

                            <div class="role-card-footer">
                                <button type="button"
                                        class="btn btn-outline btn-sm"
                                        data-id="{{ $role->id }}"
                                        data-name="{{ $role->name }}"
                                        data-guard="admin"
                                        data-action="{{ route('roles.update', $role->id) }}"
                                        data-permissions='@json($rolePermNames)'
                                        onclick="openEditRoleModal(this)">
                                    <span aria-hidden="true" class="material-symbols-outlined">edit</span>
                                    <span>تعديل الصلاحيات</span>
                                </button>

                                <form action="{{ route('roles.destroy', $role->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('هل أنت متأكد من حذف الدور «{{ $role->name }}»؟ سيتم سحبه من جميع المشرفين المرتبطين به.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <span aria-hidden="true" class="material-symbols-outlined">delete</span>
                                        <span>حذف</span>
                                    </button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="empty-card">
                            لا توجد أدوار مشرفين بعد. شغّل <code>php artisan db:seed --class=RolesAndPermissionsSeeder</code> أو أنشئ دوراً جديداً.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- ===================================================== -->
            <!-- التبويب 2: أدوار المستخدمين (guard: user)              -->
            <!-- ===================================================== -->
            <section id="panel-user-roles" class="tab-panel hidden">
                <div class="section-bar">
                    <div>
                        <h2 class="section-title">أدوار غارد المستخدمين (<span class="mono">user</span>)</h2>
                        <p class="section-sub">تحدد مستوى وصول المستخدمين المقبولين (عرض فقط، إدخال بيانات، إدارة قسم محدد...).</p>
                    </div>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="openCreateRoleModal('user')">
                        <span aria-hidden="true" class="material-symbols-outlined">add</span>
                        <span>إضافة دور مستخدم</span>
                    </button>
                </div>

                <div class="roles-grid">
                    @forelse ($userRoles as $role)
                        @php $rolePermNames = $role->permissions->pluck('name')->values()->all(); @endphp
                        <article class="role-card searchable-item">
                            <div>
                                <div class="role-card-header">
                                    <div>
                                        <h3 class="role-name">{{ $role->name }}</h3>
                                        <span class="guard-pill guard-user">غارد: user</span>
                                    </div>
                                    <span class="perm-count-pill">{{ count($rolePermNames) }} / {{ $userPermissions->count() }} صلاحية</span>
                                </div>

                                <div class="perms-chips">
                                    @forelse ($role->permissions->take(10) as $perm)
                                        <span class="perm-chip">{{ $permLabels[$perm->name] ?? $perm->name }}</span>
                                    @empty
                                        <span class="text-muted">لا توجد صلاحيات مضافة لهذا الدور بعد.</span>
                                    @endforelse
                                    @if ($role->permissions->count() > 10)
                                        <span class="perm-chip perm-chip-more">+{{ $role->permissions->count() - 10 }} أخرى</span>
                                    @endif
                                </div>
                            </div>

                            <div class="role-card-footer">
                                <button type="button"
                                        class="btn btn-outline btn-sm"
                                        data-id="{{ $role->id }}"
                                        data-name="{{ $role->name }}"
                                        data-guard="user"
                                        data-action="{{ route('roles.update', $role->id) }}"
                                        data-permissions='@json($rolePermNames)'
                                        onclick="openEditRoleModal(this)">
                                    <span aria-hidden="true" class="material-symbols-outlined">edit</span>
                                    <span>تعديل الصلاحيات</span>
                                </button>

                                <form action="{{ route('roles.destroy', $role->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('هل أنت متأكد من حذف الدور «{{ $role->name }}»؟ سيتم سحبه من جميع المستخدمين المرتبطين به.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <span aria-hidden="true" class="material-symbols-outlined">delete</span>
                                        <span>حذف</span>
                                    </button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="empty-card">
                            لا توجد أدوار مستخدمين بعد. شغّل <code>php artisan db:seed --class=RolesAndPermissionsSeeder</code> أو أنشئ دوراً جديداً.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- ===================================================== -->
            <!-- التبويب 3: توزيع الأدوار على المشرفين                  -->
            <!-- ===================================================== -->
            <section id="panel-assign-admins" class="tab-panel hidden">
                <div class="panel">
                    <div class="panel-header">
                        <h2 class="panel-title">
                            <span aria-hidden="true" class="material-symbols-outlined">supervisor_account</span>
                            <span>إسناد الأدوار للمشرفين</span>
                        </h2>
                        <span class="count-pill">الإجمالي: {{ $admins->count() }} مشرف</span>
                    </div>

                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th style="width: 6%;">#</th>
                                    <th style="width: 24%;">اسم المشرف</th>
                                    <th style="width: 24%;">البريد الإلكتروني</th>
                                    <th style="width: 16%;">الدور الحالي</th>
                                    <th style="width: 30%;">تعيين / تغيير الدور</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($admins as $index => $admin)
                                    @php $currentRole = $admin->roles->first()?->name; @endphp
                                    <tr class="searchable-item">
                                        <td class="mono text-muted">{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $admin->name }}</strong>
                                            @if ($admin->is_blocked)
                                                <span class="status-mini status-mini-blocked">محظور</span>
                                            @endif
                                        </td>
                                        <td class="mono text-muted" dir="ltr">{{ $admin->email }}</td>
                                        <td>
                                            @if ($currentRole)
                                                <span class="role-badge-assigned">{{ $currentRole }}</span>
                                            @else
                                                <span class="role-badge-none">بدون دور</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('roles.assignAdmin', $admin->id) }}" method="POST" class="assign-form">
                                                @csrf
                                                @method('PATCH')
                                                <select name="role" class="form-select form-select-sm" aria-label="اختر دور المشرف">
                                                    <option value="">— بدون دور (إلغاء الصلاحيات) —</option>
                                                    @foreach ($adminRoles as $r)
                                                        <option value="{{ $r->name }}" @selected($currentRole === $r->name)>{{ $r->name }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <span aria-hidden="true" class="material-symbols-outlined">save</span>
                                                    <span>حفظ</span>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="empty-cell">لا يوجد مشرفون مسجلون حالياً.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ===================================================== -->
            <!-- التبويب 4: توزيع الأدوار على المستخدمين المقبولين      -->
            <!-- ===================================================== -->
            <section id="panel-assign-users" class="tab-panel hidden">
                <div class="panel">
                    <div class="panel-header">
                        <h2 class="panel-title">
                            <span aria-hidden="true" class="material-symbols-outlined">group</span>
                            <span>إسناد الأدوار للمستخدمين المقبولين</span>
                        </h2>
                        <span class="count-pill">الإجمالي: {{ $users->count() }} مستخدم</span>
                    </div>

                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th style="width: 6%;">#</th>
                                    <th style="width: 24%;">اسم المستخدم</th>
                                    <th style="width: 24%;">البريد الإلكتروني</th>
                                    <th style="width: 16%;">الدور الحالي</th>
                                    <th style="width: 30%;">تعيين / تغيير الدور</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $index => $user)
                                    @php $currentRole = $user->roles->first()?->name; @endphp
                                    <tr class="searchable-item">
                                        <td class="mono text-muted">{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $user->name }}</strong>
                                            @if ($user->is_blocked)
                                                <span class="status-mini status-mini-blocked">محظور</span>
                                            @endif
                                        </td>
                                        <td class="mono text-muted" dir="ltr">{{ $user->email }}</td>
                                        <td>
                                            @if ($currentRole)
                                                <span class="role-badge-assigned">{{ $currentRole }}</span>
                                            @else
                                                <span class="role-badge-none">بدون دور</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('roles.assignUser', $user->id) }}" method="POST" class="assign-form">
                                                @csrf
                                                @method('PATCH')
                                                <select name="role" class="form-select form-select-sm" aria-label="اختر دور المستخدم">
                                                    <option value="">— بدون دور (إلغاء الصلاحيات) —</option>
                                                    @foreach ($userRoles as $r)
                                                        <option value="{{ $r->name }}" @selected($currentRole === $r->name)>{{ $r->name }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <span aria-hidden="true" class="material-symbols-outlined">save</span>
                                                    <span>حفظ</span>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="empty-cell">لا يوجد مستخدمون مقبولون حالياً.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>

<!-- ===================================================== -->
<!-- Modal 1: إنشاء دور جديد                                -->
<!-- ===================================================== -->
<div id="create-role-modal"
     class="modal-overlay {{ $openCreateModal ? '' : 'hidden' }}"
     onclick="if (event.target.id === 'create-role-modal') closeModal('create-role-modal')">
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="create-role-title">
        <div class="modal-header">
            <div class="modal-title-wrap">
                <span aria-hidden="true" class="material-symbols-outlined">add_moderator</span>
                <h2 id="create-role-title" class="modal-title">إنشاء دور جديد</h2>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeModal('create-role-modal')" aria-label="إغلاق">
                <span aria-hidden="true" class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form action="{{ route('roles.store') }}" method="POST" class="modal-body">
            @csrf

            <div class="form-grid">
                <label class="form-field">
                    <span class="form-label">اسم الدور *</span>
                    <input id="create-role-name"
                           name="name"
                           type="text"
                           class="form-input"
                           value="{{ $openCreateModal ? old('name') : '' }}"
                           placeholder="مثال: مشرف بنك الكفاءات"
                           required/>
                    @error('name', 'createRole') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="form-field">
                    <span class="form-label">نوع الحساب (Guard) *</span>
                    <select id="create-role-guard"
                            name="guard_name"
                            class="form-select"
                            onchange="toggleCreateGuardPermissions(this.value)"
                            required>
                        <option value="admin" @selected($oldCreateGuard === 'admin')>مشرف (admin)</option>
                        <option value="user" @selected($oldCreateGuard === 'user')>مستخدم (user)</option>
                    </select>
                    @error('guard_name', 'createRole') <span class="field-error">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="perms-toolbar">
                <span class="form-label">اختر الصلاحيات الممنوحة لهذا الدور:</span>
                <div class="perms-toolbar-actions">
                    <button type="button" class="btn-link" onclick="setAllModalCheckboxes('create', true)">تحديد الكل</button>
                    <span>•</span>
                    <button type="button" class="btn-link" onclick="setAllModalCheckboxes('create', false)">إلغاء الكل</button>
                </div>
            </div>

            <!-- صلاحيات غارد admin -->
            <div id="create-perms-admin" class="perms-groups-grid {{ $oldCreateGuard === 'admin' ? '' : 'hidden' }}">
                @foreach ($groupedAdminPerms as $moduleKey => $perms)
                    @php $mod = $moduleLabels[$moduleKey] ?? ['title' => $moduleKey, 'icon' => 'shield']; @endphp
                    <div class="perm-group-box">
                        <div class="perm-group-title">
                            <span aria-hidden="true" class="material-symbols-outlined">{{ $mod['icon'] }}</span>
                            <span>{{ $mod['title'] }}</span>
                        </div>
                        <div class="perm-checkbox-list">
                            @foreach ($perms as $perm)
                                <label class="perm-checkbox-item">
                                    <input type="checkbox"
                                           name="permissions[]"
                                           value="{{ $perm->name }}"
                                           @checked($openCreateModal && $oldCreateGuard === 'admin' && in_array($perm->name, $oldCreatePerms, true))
                                           @disabled($oldCreateGuard !== 'admin')/>
                                    <span>{{ $permLabels[$perm->name] ?? $perm->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- صلاحيات غارد user -->
            <div id="create-perms-user" class="perms-groups-grid {{ $oldCreateGuard === 'user' ? '' : 'hidden' }}">
                @foreach ($groupedUserPerms as $moduleKey => $perms)
                    @php $mod = $moduleLabels[$moduleKey] ?? ['title' => $moduleKey, 'icon' => 'shield']; @endphp
                    <div class="perm-group-box">
                        <div class="perm-group-title">
                            <span aria-hidden="true" class="material-symbols-outlined">{{ $mod['icon'] }}</span>
                            <span>{{ $mod['title'] }}</span>
                        </div>
                        <div class="perm-checkbox-list">
                            @foreach ($perms as $perm)
                                <label class="perm-checkbox-item">
                                    <input type="checkbox"
                                           name="permissions[]"
                                           value="{{ $perm->name }}"
                                           @checked($openCreateModal && $oldCreateGuard === 'user' && in_array($perm->name, $oldCreatePerms, true))
                                           @disabled($oldCreateGuard !== 'user')/>
                                    <span>{{ $permLabels[$perm->name] ?? $perm->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            @error('permissions', 'createRole') <span class="field-error">{{ $message }}</span> @enderror

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('create-role-modal')">إلغاء</button>
                <button type="submit" class="btn btn-primary">
                    <span aria-hidden="true" class="material-symbols-outlined">check</span>
                    <span>حفظ وإنشاء الدور</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ===================================================== -->
<!-- Modal 2: تعديل دور وصلاحياته                           -->
<!-- ===================================================== -->
<div id="edit-role-modal"
     class="modal-overlay {{ $openEditModal ? '' : 'hidden' }}"
     onclick="if (event.target.id === 'edit-role-modal') closeModal('edit-role-modal')">
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="edit-role-title">
        <div class="modal-header">
            <div class="modal-title-wrap">
                <span aria-hidden="true" class="material-symbols-outlined">edit_square</span>
                <h2 id="edit-role-title" class="modal-title">تعديل الدور والصلاحيات</h2>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeModal('edit-role-modal')" aria-label="إغلاق">
                <span aria-hidden="true" class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form id="edit-role-form"
              action="{{ old('_edit_role_id') ? route('roles.update', old('_edit_role_id')) : '#' }}"
              method="POST"
              class="modal-body">
            @csrf
            @method('PUT')
            <input type="hidden" name="_edit_role_id" id="edit-role-id" value="{{ old('_edit_role_id') }}"/>
            <input type="hidden" name="_edit_role_guard" id="edit-role-guard-hidden" value="{{ $oldEditGuard }}"/>

            <div class="form-grid">
                <label class="form-field">
                    <span class="form-label">اسم الدور *</span>
                    <input id="edit-role-name"
                           name="name"
                           type="text"
                           class="form-input"
                           value="{{ $openEditModal ? old('name') : '' }}"
                           required/>
                    @error('name', 'editRole') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <div class="form-field">
                    <span class="form-label">نوع الحساب (Guard)</span>
                    <div id="edit-role-guard-display" class="guard-readonly-box">
                        {{ $oldEditGuard === 'user' ? 'مستخدم (user)' : 'مشرف (admin)' }}
                    </div>
                </div>
            </div>

            <div class="perms-toolbar">
                <span class="form-label">صلاحيات الدور:</span>
                <div class="perms-toolbar-actions">
                    <button type="button" class="btn-link" onclick="setAllModalCheckboxes('edit', true)">تحديد الكل</button>
                    <span>•</span>
                    <button type="button" class="btn-link" onclick="setAllModalCheckboxes('edit', false)">إلغاء الكل</button>
                </div>
            </div>

            <!-- صلاحيات تعديل غارد admin -->
            <div id="edit-perms-admin" class="perms-groups-grid {{ $oldEditGuard === 'admin' ? '' : 'hidden' }}">
                @foreach ($groupedAdminPerms as $moduleKey => $perms)
                    @php $mod = $moduleLabels[$moduleKey] ?? ['title' => $moduleKey, 'icon' => 'shield']; @endphp
                    <div class="perm-group-box">
                        <div class="perm-group-title">
                            <span aria-hidden="true" class="material-symbols-outlined">{{ $mod['icon'] }}</span>
                            <span>{{ $mod['title'] }}</span>
                        </div>
                        <div class="perm-checkbox-list">
                            @foreach ($perms as $perm)
                                <label class="perm-checkbox-item">
                                    <input type="checkbox"
                                           name="permissions[]"
                                           value="{{ $perm->name }}"
                                           @checked($openEditModal && $oldEditGuard === 'admin' && in_array($perm->name, $oldEditPerms, true))
                                           @disabled($oldEditGuard !== 'admin')/>
                                    <span>{{ $permLabels[$perm->name] ?? $perm->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- صلاحيات تعديل غارد user -->
            <div id="edit-perms-user" class="perms-groups-grid {{ $oldEditGuard === 'user' ? '' : 'hidden' }}">
                @foreach ($groupedUserPerms as $moduleKey => $perms)
                    @php $mod = $moduleLabels[$moduleKey] ?? ['title' => $moduleKey, 'icon' => 'shield']; @endphp
                    <div class="perm-group-box">
                        <div class="perm-group-title">
                            <span aria-hidden="true" class="material-symbols-outlined">{{ $mod['icon'] }}</span>
                            <span>{{ $mod['title'] }}</span>
                        </div>
                        <div class="perm-checkbox-list">
                            @foreach ($perms as $perm)
                                <label class="perm-checkbox-item">
                                    <input type="checkbox"
                                           name="permissions[]"
                                           value="{{ $perm->name }}"
                                           @checked($openEditModal && $oldEditGuard === 'user' && in_array($perm->name, $oldEditPerms, true))
                                           @disabled($oldEditGuard !== 'user')/>
                                    <span>{{ $permLabels[$perm->name] ?? $perm->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('edit-role-modal')">إلغاء</button>
                <button type="submit" class="btn btn-primary">
                    <span aria-hidden="true" class="material-symbols-outlined">save</span>
                    <span>حفظ التعديلات</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentTab = 'admin-roles';

    function switchTab(tabKey, btn) {
        currentTab = tabKey;

        ['admin-roles', 'user-roles', 'assign-admins', 'assign-users'].forEach((key) => {
            document.getElementById(`panel-${key}`)?.classList.toggle('hidden', key !== tabKey);
        });

        document.querySelectorAll('.tab-btn').forEach((b) => {
            b.classList.toggle('active', b === btn);
        });

        filterActiveTab();
    }

    function filterActiveTab() {
        const query = (document.getElementById('roles-global-search')?.value || '').trim().toLowerCase();
        const activePanel = document.getElementById(`panel-${currentTab}`);
        if (!activePanel) return;

        activePanel.querySelectorAll('.searchable-item').forEach((el) => {
            const match = !query || el.textContent.toLowerCase().includes(query);
            el.style.display = match ? '' : 'none';
        });
    }

    function openModal(id) {
        document.getElementById(id)?.classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id)?.classList.add('hidden');
    }

    function toggleGuardContainers(prefix, guard) {
        const adminBox = document.getElementById(`${prefix}-perms-admin`);
        const userBox  = document.getElementById(`${prefix}-perms-user`);
        const isAdmin  = guard === 'admin';

        adminBox?.classList.toggle('hidden', !isAdmin);
        userBox?.classList.toggle('hidden', isAdmin);

        adminBox?.querySelectorAll('input[type="checkbox"]').forEach((cb) => { cb.disabled = !isAdmin; });
        userBox?.querySelectorAll('input[type="checkbox"]').forEach((cb) => { cb.disabled = isAdmin; });
    }

    function toggleCreateGuardPermissions(guard) {
        toggleGuardContainers('create', guard);
    }

    function openCreateRoleModal(preferredGuard = null) {
        const guardSelect = document.getElementById('create-role-guard');
        if (preferredGuard && guardSelect) {
            guardSelect.value = preferredGuard;
        }
        toggleCreateGuardPermissions(guardSelect?.value || 'admin');
        openModal('create-role-modal');
        setTimeout(() => document.getElementById('create-role-name')?.focus(), 50);
    }

    function openEditRoleModal(btn) {
        const guard = btn.dataset.guard || 'admin';
        let perms = [];
        try {
            perms = JSON.parse(btn.dataset.permissions || '[]');
        } catch (_) {
            perms = [];
        }

        document.getElementById('edit-role-form').action = btn.dataset.action;
        document.getElementById('edit-role-id').value = btn.dataset.id;
        document.getElementById('edit-role-guard-hidden').value = guard;
        document.getElementById('edit-role-name').value = btn.dataset.name || '';
        document.getElementById('edit-role-guard-display').textContent =
            guard === 'user' ? 'مستخدم (user)' : 'مشرف (admin)';

        toggleGuardContainers('edit', guard);

        const activeBox = document.getElementById(`edit-perms-${guard}`);
        activeBox?.querySelectorAll('input[type="checkbox"]').forEach((cb) => {
            cb.checked = perms.includes(cb.value);
        });

        openModal('edit-role-modal');
    }

    function setAllModalCheckboxes(prefix, checked) {
        const guard = prefix === 'create'
            ? (document.getElementById('create-role-guard')?.value || 'admin')
            : (document.getElementById('edit-role-guard-hidden')?.value || 'admin');

        const activeBox = document.getElementById(`${prefix}-perms-${guard}`);
        activeBox?.querySelectorAll('input[type="checkbox"]:not(:disabled)').forEach((cb) => {
            cb.checked = checked;
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeModal('create-role-modal');
            closeModal('edit-role-modal');
        }
    });
</script>
</body>
</html>
