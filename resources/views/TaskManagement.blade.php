<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>إدارة المهام — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="{{ asset('css/TaskManagement.css') }}" rel="stylesheet"/>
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

    $openCreateModal = $isSuperAdmin && $errors->createTask->any();
    $openEditModal   = $isSuperAdmin && $errors->editTask->any();
@endphp

<div class="app-shell">
    <div class="sidebar-backdrop hidden" id="sidebar-backdrop" onclick="toggleSidebar()"></div>

    <!-- القائمة الجانبية -->
    <aside class="sidebar" id="app-sidebar">
        <div>
            <div class="sidebar-brand">
                <div class="brand-group">
                    <div class="brand-icon">
                        <span aria-hidden="true" class="material-symbols-outlined">account_balance</span>
                    </div>
                    <div class="brand-text">
                        <span class="brand-title">منصة الثقافة المؤسسية</span>
                        <span class="brand-sub">Institutional Culture Hub</span>
                    </div>
                </div>
                <button aria-label="إغلاق القائمة" class="sidebar-close" onclick="toggleSidebar()" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined">close</span>
                </button>
            </div>

            <div class="sidebar-scope">
                <span>النطاق: إدارة الثقافة المؤسسية</span>
                <span aria-hidden="true" class="material-symbols-outlined">corporate_fare</span>
            </div>

            <nav aria-label="القائمة الرئيسية" class="sidebar-nav">
                <a class="nav-item" href="{{ route('index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined">dashboard</span>
                    <span>لوحة التحكم الرئيسية</span>
                </a>
                <a aria-current="page" class="nav-item active" href="{{ route('tasks.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined">task_alt</span>
                    <span>إدارة المهام</span>
                </a>
                <a class="nav-item" href="{{ route('talent.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined">groups</span>
                    <span>بنك الكفاءات</span>
                </a>
                <a class="nav-item" href="{{ route('projects.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined">folder_managed</span>
                    <span>بنك المشاريع والبرامج</span>
                </a>
                <a class="nav-item" href="{{ route('reports.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined">assessment</span>
                    <span>تقارير العمل</span>
                </a>
                <a class="nav-item" href="{{ route('attachments.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined">perm_media</span>
                    <span>الاستوديو الإعلامي</span>
                </a>
                <div class="nav-divider"></div>
                <a class="nav-item" href="{{ route('users.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined">manage_accounts</span>
                    <span>إدارة المستخدمين</span>
                </a>
            </nav>
        </div>

        <div class="sidebar-footer">
            <span class="mono">v2.4 • Enterprise</span>
            <span>بنية موحدة</span>
        </div>
    </aside>

    <!-- العمود الرئيسي -->
    <div class="main-column">
        <!-- الشريط العلوي -->
        <header class="topbar">
            <div class="topbar-start">
                <button aria-label="فتح القائمة الجانبية" class="menu-btn" onclick="toggleSidebar()" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined">menu</span>
                </button>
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

        <!-- محتوى الصفحة -->
        <main class="page-content">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    <span aria-hidden="true" class="material-symbols-outlined">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    <span aria-hidden="true" class="material-symbols-outlined">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <span aria-hidden="true" class="material-symbols-outlined">error</span>
                    <ul class="alert-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- ترويسة الصفحة -->
            <section class="page-header">
                <div>
                    <h1 class="page-title">{{ $isSuperAdmin ? 'إدارة وتوزيع المهام' : 'المهام الموكلة إليّ' }}</h1>
                    <p class="page-subtitle">
                        {{ $isSuperAdmin
                            ? 'إنشاء المهام وتوجيهها للمشرفين والمستخدمين ومتابعة حالات التنفيذ والمدد الزمنية.'
                            : 'استعرض مهامك وحدّث حالتها؛ يتم تسجيل وقت البدء والاكتمال وحساب المدة تلقائياً.' }}
                    </p>
                </div>

                @if ($isSuperAdmin)
                    <div class="header-actions">
                        <button type="button" class="btn btn-primary" onclick="openModal('create-task-modal')">
                            <span aria-hidden="true" class="material-symbols-outlined">add_task</span>
                            <span>إضافة مهمة جديدة</span>
                        </button>
                    </div>
                @endif
            </section>

            <!-- بطاقات الإحصائيات الخمس -->
            <section class="kpi-grid">
                <article class="kpi-card">
                    <span class="kpi-label">إجمالي المهام</span>
                    <span class="kpi-value kpi-primary">{{ $stats['total'] }}</span>
                </article>
                <article class="kpi-card">
                    <span class="kpi-label">معلق</span>
                    <span class="kpi-value kpi-warning">{{ $stats['pending'] }}</span>
                </article>
                <article class="kpi-card">
                    <span class="kpi-label">قيد التنفيذ</span>
                    <span class="kpi-value kpi-info">{{ $stats['in_progress'] }}</span>
                </article>
                <article class="kpi-card">
                    <span class="kpi-label">اكتمل</span>
                    <span class="kpi-value kpi-success">{{ $stats['completed'] }}</span>
                </article>
                <article class="kpi-card">
                    <span class="kpi-label">مرفوض</span>
                    <span class="kpi-value kpi-danger">{{ $stats['rejected'] }}</span>
                </article>
            </section>

            <!-- شريط البحث والفلترة -->
            <section class="panel">
                <form method="GET" action="{{ route('tasks.index') }}" class="filter-form">
                    <div class="filter-search">
                        <span aria-hidden="true" class="material-symbols-outlined">search</span>
                        <input type="search"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-input"
                               placeholder="ابحث باسم المهمة أو تفاصيلها..."/>
                    </div>

                    <select name="status" class="form-select" style="width: auto;" onchange="this.form.submit()">
                        <option value="">كل الحالات</option>
                        @foreach (\App\Models\Task::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <select name="priority" class="form-select" style="width: auto;" onchange="this.form.submit()">
                        <option value="">كل الأولويات</option>
                        @foreach (\App\Models\Task::PRIORITIES as $key => $label)
                            <option value="{{ $key }}" @selected(request('priority') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn btn-secondary btn-sm">تطبيق</button>

                    @if (request()->hasAny(['search', 'status', 'priority']))
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline btn-sm">إعادة ضبط</a>
                    @endif
                </form>
            </section>

            <!-- قائمة المهام -->
            <section class="tasks-list">
                @forelse ($tasks as $task)
                    @php
                        $isAdminAssignee = $task->assignee_type === \App\Models\Admin::class;
                        $targetValue     = ($isAdminAssignee ? 'admin:' : 'user:') . $task->assignee_id;
                    @endphp

                    <article class="task-card prio-{{ $task->priority }}">
                        <div class="task-top">
                            <div class="task-title-wrap">
                                <h2 class="task-title">{{ $task->title }}</h2>
                                <div class="task-badges">
                                    <span class="badge priority-{{ $task->priority }}">
                                        <span aria-hidden="true" class="material-symbols-outlined">flag</span>
                                        <span>{{ $task->priority_label }}</span>
                                    </span>
                                    <span class="badge status-{{ $task->status }}">
                                        <span>{{ $task->status_label }}</span>
                                    </span>
                                </div>
                            </div>

                            @if ($task->formatted_duration)
                                <span class="duration-pill" title="المدة المستغرقة للتنفيذ">
                                    <span aria-hidden="true" class="material-symbols-outlined">timer</span>
                                    <span>مدة التنفيذ: {{ $task->formatted_duration }}</span>
                                </span>
                            @endif
                        </div>

                        @if (filled($task->description))
                            <p class="task-description">{{ $task->description }}</p>
                        @endif

                        <!-- تفاصيل الموظف والتواريخ التلقائية -->
                        <div class="task-meta-grid">
                            <div class="meta-item">
                                <span aria-hidden="true" class="material-symbols-outlined">person</span>
                                <span>موجهة إلى:</span>
                                <strong>{{ $task->assignee?->name ?? 'حساب محذوف' }}</strong>
                                <span class="role-chip {{ $isAdminAssignee ? 'role-admin' : 'role-user' }}">
                                    {{ $isAdminAssignee ? 'أدمن' : 'مستخدم' }}
                                </span>
                            </div>

                            <div class="meta-item">
                                <span aria-hidden="true" class="material-symbols-outlined">calendar_add_on</span>
                                <span>تاريخ الإنشاء:</span>
                                <strong class="mono">{{ $task->created_at?->format('Y-m-d H:i') }}</strong>
                            </div>

                            <div class="meta-item">
                                <span aria-hidden="true" class="material-symbols-outlined">play_circle</span>
                                <span>وقت البدء:</span>
                                <strong class="mono">{{ $task->started_at?->format('Y-m-d H:i') ?? '—' }}</strong>
                            </div>

                            <div class="meta-item">
                                <span aria-hidden="true" class="material-symbols-outlined">check_circle</span>
                                <span>وقت الاكتمال:</span>
                                <strong class="mono">{{ $task->completed_at?->format('Y-m-d H:i') ?? '—' }}</strong>
                            </div>
                        </div>

                        @if ($task->status === 'rejected' && filled($task->rejection_note))
                            <div class="rejection-box">
                                <span aria-hidden="true" class="material-symbols-outlined">report</span>
                                <div>
                                    <strong>ملاحظة الرفض:</strong>
                                    <span>{{ $task->rejection_note }}</span>
                                </div>
                            </div>
                        @endif

                        <!-- شريط تحديث الحالة وأزرار السوبر أدمن -->
                        <div class="task-footer">
                            <form action="{{ route('tasks.updateStatus', $task->id) }}"
                                  method="POST"
                                  class="status-control"
                                  id="status-form-{{ $task->id }}">
                                @csrf
                                @method('PATCH')
                                <label for="status-select-{{ $task->id }}" class="form-label">تحديث الحالة:</label>
                                <select id="status-select-{{ $task->id }}"
                                        name="status"
                                        class="status-select"
                                        data-current="{{ $task->status }}"
                                        data-task-id="{{ $task->id }}"
                                        data-task-title="{{ $task->title }}"
                                        data-action="{{ route('tasks.updateStatus', $task->id) }}"
                                        onchange="handleStatusChange(this)">
                                    @foreach (\App\Models\Task::STATUSES as $key => $label)
                                        <option value="{{ $key }}" @selected($task->status === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>

                            @if ($isSuperAdmin)
                                <div class="admin-actions">
                                    <button type="button"
                                            class="btn btn-outline btn-sm"
                                            data-id="{{ $task->id }}"
                                            data-action="{{ route('tasks.update', $task->id) }}"
                                            data-title="{{ $task->title }}"
                                            data-description="{{ $task->description }}"
                                            data-target="{{ $targetValue }}"
                                            data-priority="{{ $task->priority }}"
                                            onclick="openEditModal(this)">
                                        <span aria-hidden="true" class="material-symbols-outlined">edit</span>
                                        <span>تعديل</span>
                                    </button>

                                    <form action="{{ route('tasks.destroy', $task->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذه المهمة نهائياً؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <span aria-hidden="true" class="material-symbols-outlined">delete</span>
                                            <span>حذف</span>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="empty-card">
                        {{ $isSuperAdmin
                            ? 'لا توجد مهام مضافة بعد. اضغط على «إضافة مهمة جديدة» للبدء.'
                            : 'لا توجد مهام موجهة إليك حالياً.' }}
                    </div>
                @endforelse
            </section>

            @if ($tasks->hasPages())
                <div class="pagination-wrap">
                    {{ $tasks->links() }}
                </div>
            @endif
        </main>
    </div>
</div>

<!-- ================================================= -->
<!-- Modal 1: ملاحظة الرفض الإجبارية (للجميع)           -->
<!-- ================================================= -->
<div class="modal-overlay hidden" id="reject-modal" onclick="if (event.target.id === 'reject-modal') cancelRejectModal()">
    <div class="modal-box">
        <div class="modal-header">
            <h2 class="modal-title">تأكيد رفض المهمة</h2>
            <button type="button" onclick="cancelRejectModal()" aria-label="إغلاق">
                <span aria-hidden="true" class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form id="reject-form" method="POST" class="modal-body">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="rejected"/>

            <p style="margin-bottom: 12px; color: var(--color-on-surface-variant);">
                المهمة: <strong id="reject-task-title" style="color: var(--color-primary);"></strong>
            </p>

            <label class="form-field full">
                <span class="form-label">سبب / ملاحظة الرفض (إجباري) *</span>
                <textarea id="reject-note-input"
                          name="rejection_note"
                          rows="4"
                          class="form-textarea"
                          placeholder="اكتب سبب رفض المهمة بوضوح..."
                          required></textarea>
            </label>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="cancelRejectModal()">إلغاء</button>
                <button type="submit" class="btn btn-danger">تأكيد الرفض وحفظ الملاحظة</button>
            </div>
        </form>
    </div>
</div>

@if ($isSuperAdmin)
<!-- ================================================= -->
<!-- Modal 2: إنشاء مهمة جديدة (SuperAdmin فقط)         -->
<!-- ================================================= -->
<div class="modal-overlay {{ $openCreateModal ? '' : 'hidden' }}"
     id="create-task-modal"
     onclick="if (event.target.id === 'create-task-modal') closeModal('create-task-modal')">
    <div class="modal-box">
        <div class="modal-header">
            <h2 class="modal-title">إضافة مهمة جديدة</h2>
            <button type="button" onclick="closeModal('create-task-modal')" aria-label="إغلاق">
                <span aria-hidden="true" class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form action="{{ route('tasks.store') }}" method="POST" class="modal-body">
            @csrf
            <div class="form-grid">
                <label class="form-field full">
                    <span class="form-label">اسم المهمة *</span>
                    <input name="title" type="text" class="form-input" value="{{ old('title') }}" required/>
                    @error('title', 'createTask') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="form-field">
                    <span class="form-label">توجيه المهمة إلى *</span>
                    <select name="assignee_target" class="form-select" required>
                        <option value="">-- اختر المشرف أو المستخدم --</option>
                        @if ($admins->isNotEmpty())
                            <optgroup label="المشرفون (Admins)">
                                @foreach ($admins as $admin)
                                    <option value="admin:{{ $admin->id }}" @selected(old('assignee_target') === 'admin:' . $admin->id)>
                                        {{ $admin->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                        @if ($users->isNotEmpty())
                            <optgroup label="المستخدمون (Users)">
                                @foreach ($users as $user)
                                    <option value="user:{{ $user->id }}" @selected(old('assignee_target') === 'user:' . $user->id)>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                    @error('assignee_target', 'createTask') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="form-field">
                    <span class="form-label">تصنيف الأولوية *</span>
                    <select name="priority" class="form-select" required>
                        @foreach (\App\Models\Task::PRIORITIES as $key => $label)
                            <option value="{{ $key }}" @selected(old('priority', 'second') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('priority', 'createTask') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="form-field full">
                    <span class="form-label">تفاصيل المهمة</span>
                    <textarea name="description" rows="4" class="form-textarea" placeholder="اشرح المطلوب تنفيذه وأي ملاحظات إضافية...">{{ old('description') }}</textarea>
                    @error('description', 'createTask') <span class="field-error">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('create-task-modal')">إلغاء</button>
                <button type="submit" class="btn btn-primary">حفظ وإسناد المهمة</button>
            </div>
        </form>
    </div>
</div>

<!-- ================================================= -->
<!-- Modal 3: تعديل مهمة (SuperAdmin فقط)               -->
<!-- ================================================= -->
<div class="modal-overlay {{ $openEditModal ? '' : 'hidden' }}"
     id="edit-task-modal"
     onclick="if (event.target.id === 'edit-task-modal') closeModal('edit-task-modal')">
    <div class="modal-box">
        <div class="modal-header">
            <h2 class="modal-title">تعديل بيانات المهمة</h2>
            <button type="button" onclick="closeModal('edit-task-modal')" aria-label="إغلاق">
                <span aria-hidden="true" class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form id="edit-task-form"
              action="{{ old('_edit_task_id') ? route('tasks.update', old('_edit_task_id')) : '#' }}"
              method="POST"
              class="modal-body">
            @csrf
            @method('PUT')
            <input type="hidden" name="_edit_task_id" id="edit-task-id" value="{{ old('_edit_task_id') }}"/>

            <div class="form-grid">
                <label class="form-field full">
                    <span class="form-label">اسم المهمة *</span>
                    <input id="edit-title" name="title" type="text" class="form-input" value="{{ $openEditModal ? old('title') : '' }}" required/>
                    @error('title', 'editTask') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="form-field">
                    <span class="form-label">توجيه المهمة إلى *</span>
                    <select id="edit-assignee" name="assignee_target" class="form-select" required>
                        <option value="">-- اختر المشرف أو المستخدم --</option>
                        @if ($admins->isNotEmpty())
                            <optgroup label="المشرفون (Admins)">
                                @foreach ($admins as $admin)
                                    <option value="admin:{{ $admin->id }}" @selected($openEditModal && old('assignee_target') === 'admin:' . $admin->id)>
                                        {{ $admin->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                        @if ($users->isNotEmpty())
                            <optgroup label="المستخدمون (Users)">
                                @foreach ($users as $user)
                                    <option value="user:{{ $user->id }}" @selected($openEditModal && old('assignee_target') === 'user:' . $user->id)>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                    @error('assignee_target', 'editTask') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="form-field">
                    <span class="form-label">تصنيف الأولوية *</span>
                    <select id="edit-priority" name="priority" class="form-select" required>
                        @foreach (\App\Models\Task::PRIORITIES as $key => $label)
                            <option value="{{ $key }}" @selected($openEditModal && old('priority') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('priority', 'editTask') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="form-field full">
                    <span class="form-label">تفاصيل المهمة</span>
                    <textarea id="edit-description" name="description" rows="4" class="form-textarea">{{ $openEditModal ? old('description') : '' }}</textarea>
                    @error('description', 'editTask') <span class="field-error">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('edit-task-modal')">إلغاء</button>
                <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
    let activeRejectSelect = null;

    function toggleSidebar() {
        document.getElementById('app-sidebar')?.classList.toggle('open');
        document.getElementById('sidebar-backdrop')?.classList.toggle('hidden');
    }

    function openModal(id) {
        document.getElementById(id)?.classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id)?.classList.add('hidden');
    }

    // عند تغيير الحالة: لو "مرفوض" يفتح مودال الملاحظة الإجباري، وإلا يرسل الفورم مباشرة
    function handleStatusChange(selectEl) {
        const newStatus = selectEl.value;

        if (newStatus === 'rejected') {
            activeRejectSelect = selectEl;
            document.getElementById('reject-form').action = selectEl.dataset.action;
            document.getElementById('reject-task-title').textContent = selectEl.dataset.taskTitle;
            const noteInput = document.getElementById('reject-note-input');
            noteInput.value = '';
            openModal('reject-modal');
            setTimeout(() => noteInput.focus(), 50);
            return;
        }

        selectEl.form.submit();
    }

    function cancelRejectModal() {
        if (activeRejectSelect) {
            activeRejectSelect.value = activeRejectSelect.dataset.current;
            activeRejectSelect = null;
        }
        closeModal('reject-modal');
    }

    // تعبئة وفتح مودال التعديل للـ SuperAdmin
    function openEditModal(btn) {
        document.getElementById('edit-task-form').action = btn.dataset.action;
        document.getElementById('edit-task-id').value = btn.dataset.id;
        document.getElementById('edit-title').value = btn.dataset.title || '';
        document.getElementById('edit-description').value = btn.dataset.description || '';
        document.getElementById('edit-assignee').value = btn.dataset.target || '';
        document.getElementById('edit-priority').value = btn.dataset.priority || 'second';
        openModal('edit-task-modal');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            cancelRejectModal();
            closeModal('create-task-modal');
            closeModal('edit-task-modal');
        }
    });
</script>
</body>
</html>
