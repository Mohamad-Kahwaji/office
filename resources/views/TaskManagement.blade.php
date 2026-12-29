<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>إدارة المهام — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="{{ asset('css/TaskManagement.css') }}" rel="stylesheet"/>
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

    $openCreateModal = $isSuperAdmin && $errors->createTask->any();
    $openEditModal   = $isSuperAdmin && $errors->editTask->any();
@endphp

<div class="app-shell">
    @include('partials.sidebar', ['style' => 'custom'])

    <div class="main-column">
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

        <main class="page-content">
            <div id="live-alert-container">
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
            </div>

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

            <section class="kpi-grid" id="tasks-kpis">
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

            <section class="panel">
                <form method="GET" action="{{ route('tasks.index') }}" class="filter-form" id="tasks-filter-form">
                    <div class="filter-search">
                        <span aria-hidden="true" class="material-symbols-outlined">search</span>
                        <input type="search"
                               id="filter-search-input"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-input"
                               placeholder="ابحث باسم المهمة أو تفاصيلها..."/>
                    </div>

                    <select id="filter-status-select" name="status" class="form-select" style="width: auto;">
                        <option value="">كل الحالات</option>
                        @foreach (\App\Models\Task::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <select id="filter-priority-select" name="priority" class="form-select" style="width: auto;">
                        <option value="">كل الأولويات</option>
                        @foreach (\App\Models\Task::PRIORITIES as $key => $label)
                            <option value="{{ $key }}" @selected(request('priority') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <button type="button"
                            id="filter-reset-btn"
                            class="btn btn-outline btn-sm {{ request()->hasAny(['search', 'status', 'priority']) ? '' : 'hidden' }}"
                            onclick="resetTaskFilters()">
                        إعادة ضبط
                    </button>
                </form>
            </section>

            <section class="tasks-list" id="tasks-list">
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

                        <div class="task-footer">
                            @can('tasks.status')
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
                            @else
                                <span class="text-muted">الحالة الحالية: <strong>{{ $task->status_label }}</strong></span>
                            @endcan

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
                                          class="task-delete-form">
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

            <div class="pagination-wrap" id="tasks-pagination">
                @if ($tasks->hasPages())
                    {{ $tasks->links() }}
                @endif
            </div>
        </main>
    </div>
</div>

@can('tasks.status')
<!-- Modal 1: ملاحظة الرفض الإجبارية -->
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
@endcan

@if ($isSuperAdmin)
<!-- Modal 2: إنشاء مهمة جديدة (SuperAdmin فقط) -->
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

        <form id="create-task-form" action="{{ route('tasks.store') }}" method="POST" class="modal-body">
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

<!-- Modal 3: تعديل مهمة (SuperAdmin فقط) -->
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
    (function () {
        var POLL_INTERVAL_MS = 5000;
        var DEBOUNCE_MS = 250;
        var activeRejectSelect = null;
        var debounceTimer = null;
        var activeFetchController = null;
        var isMutating = false;
        var alertTimer = null;
        var currentPageUrl = window.location.href;

        function openModal(id) {
            var el = document.getElementById(id);
            if (el) el.classList.remove('hidden');
        }

        function closeModal(id) {
            var el = document.getElementById(id);
            if (el) el.classList.add('hidden');
        }

        function isAnyModalOpen() {
            var ids = ['reject-modal', 'create-task-modal', 'edit-task-modal'];
            for (var i = 0; i < ids.length; i++) {
                var modal = document.getElementById(ids[i]);
                if (modal && !modal.classList.contains('hidden')) {
                    return true;
                }
            }
            return false;
        }

        function showLiveAlert(type, message) {
            var container = document.getElementById('live-alert-container');
            if (!container || !message) return;

            var isError = type === 'error';
            var icon = isError ? 'error' : 'check_circle';
            var cls = isError ? 'alert alert-error' : 'alert alert-success';

            container.innerHTML = '';
            var box = document.createElement('div');
            box.className = cls;
            box.setAttribute('role', 'alert');

            var iconSpan = document.createElement('span');
            iconSpan.setAttribute('aria-hidden', 'true');
            iconSpan.className = 'material-symbols-outlined';
            iconSpan.textContent = icon;

            var textSpan = document.createElement('span');
            textSpan.textContent = message;

            box.appendChild(iconSpan);
            box.appendChild(textSpan);
            container.appendChild(box);

            clearTimeout(alertTimer);
            alertTimer = setTimeout(function () {
                container.innerHTML = '';
            }, 4000);
        }

        function updateResetButtonVisibility() {
            var resetBtn = document.getElementById('filter-reset-btn');
            if (!resetBtn) return;

            var searchInput = document.getElementById('filter-search-input');
            var statusSelect = document.getElementById('filter-status-select');
            var prioritySelect = document.getElementById('filter-priority-select');

            var hasFilter =
                (searchInput && searchInput.value.trim() !== '') ||
                (statusSelect && statusSelect.value !== '') ||
                (prioritySelect && prioritySelect.value !== '');

            if (hasFilter) {
                resetBtn.classList.remove('hidden');
            } else {
                resetBtn.classList.add('hidden');
            }
        }

        function buildFilterUrl() {
            var form = document.getElementById('tasks-filter-form');
            var baseUrl = (form && form.getAttribute('action')) ? form.getAttribute('action') : window.location.pathname;
            var url = new URL(baseUrl, window.location.origin);

            if (form) {
                var fd = new FormData(form);
                fd.forEach(function (val, key) {
                    var clean = (val || '').toString().trim();
                    if (clean !== '') {
                        url.searchParams.set(key, clean);
                    }
                });
            }

            return url.toString();
        }

        async function refreshTasksPage(options) {
            options = options || {};
            var isBackground = !!options.background;

            if (isBackground) {
                if (document.hidden || isMutating || isAnyModalOpen()) return;
                var activeEl = document.activeElement;
                var listEl = document.getElementById('tasks-list');
                if (activeEl && listEl && listEl.contains(activeEl)) {
                    var tag = activeEl.tagName;
                    if (tag === 'SELECT' || tag === 'INPUT' || tag === 'TEXTAREA') {
                        return;
                    }
                }
            }

            var targetUrl = options.url || (isBackground ? currentPageUrl : buildFilterUrl());
            currentPageUrl = targetUrl;

            if (!isBackground && window.history && window.history.replaceState) {
                window.history.replaceState({}, '', targetUrl);
            }

            if (activeFetchController) {
                activeFetchController.abort();
            }
            activeFetchController = new AbortController();

            try {
                var res = await fetch(targetUrl, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    },
                    signal: activeFetchController.signal
                });

                if (!res.ok) return;

                var html = await res.text();
                var doc = new DOMParser().parseFromString(html, 'text/html');

                var idsToSwap = ['tasks-kpis', 'tasks-list', 'tasks-pagination'];
                for (var i = 0; i < idsToSwap.length; i++) {
                    var id = idsToSwap[i];
                    var incoming = doc.getElementById(id);
                    var current = document.getElementById(id);
                    if (incoming && current && current.innerHTML !== incoming.innerHTML) {
                        current.innerHTML = incoming.innerHTML;
                    }
                }
            } catch (err) {
                if (err && err.name !== 'AbortError') {
                    console.error('Tasks live refresh failed:', err);
                }
            }
        }

        async function submitFormAjax(form, fallbackSuccessMsg) {
            isMutating = true;
            var submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            try {
                var res = await fetch(form.getAttribute('action'), {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json, text/html'
                    }
                });

                var contentType = res.headers.get('content-type') || '';

                if (res.status === 422 && contentType.indexOf('application/json') !== -1) {
                    var errData = await res.json();
                    var firstMsg = errData.message || 'يرجى التحقق من الحقول المدخلة.';
                    if (errData.errors) {
                        var keys = Object.keys(errData.errors);
                        if (keys.length > 0 && errData.errors[keys[0]].length > 0) {
                            firstMsg = errData.errors[keys[0]][0];
                        }
                    }
                    showLiveAlert('error', firstMsg);
                    return false;
                }

                if (!res.ok) {
                    throw new Error('HTTP ' + res.status);
                }

                var msg = fallbackSuccessMsg;
                if (contentType.indexOf('application/json') !== -1) {
                    var json = await res.json();
                    if (json && json.message) msg = json.message;
                } else {
                    var bodyHtml = await res.text();
                    var parsed = new DOMParser().parseFromString(bodyHtml, 'text/html');
                    var alertErr = parsed.querySelector('.alert-error');
                    if (alertErr) {
                        showLiveAlert('error', alertErr.textContent.trim());
                        return false;
                    }
                    var alertOk = parsed.querySelector('.alert-success span:last-child');
                    if (alertOk && alertOk.textContent.trim()) {
                        msg = alertOk.textContent.trim();
                    }
                }

                isMutating = false;
                await refreshTasksPage({ background: false, url: currentPageUrl });
                showLiveAlert('success', msg);
                return true;
            } catch (err) {
                console.error('Task action failed:', err);
                showLiveAlert('error', 'تعذر تنفيذ العملية، يرجى المحاولة مرة أخرى.');
                return false;
            } finally {
                isMutating = false;
                if (submitBtn) submitBtn.disabled = false;
            }
        }

        async function handleStatusChange(selectEl) {
            var newStatus = selectEl.value;

            if (newStatus === 'rejected') {
                activeRejectSelect = selectEl;
                var rejectForm = document.getElementById('reject-form');
                var titleEl = document.getElementById('reject-task-title');
                var noteInput = document.getElementById('reject-note-input');

                if (rejectForm) rejectForm.action = selectEl.dataset.action;
                if (titleEl) titleEl.textContent = selectEl.dataset.taskTitle || '';
                if (noteInput) noteInput.value = '';

                openModal('reject-modal');
                if (noteInput) {
                    setTimeout(function () { noteInput.focus(); }, 50);
                }
                return;
            }

            selectEl.disabled = true;
            var ok = await submitFormAjax(selectEl.form, 'تم تحديث حالة المهمة بنجاح.');
            if (!ok) {
                selectEl.value = selectEl.dataset.current;
                selectEl.disabled = false;
            }
        }

        function cancelRejectModal() {
            if (activeRejectSelect) {
                activeRejectSelect.value = activeRejectSelect.dataset.current;
                activeRejectSelect = null;
            }
            closeModal('reject-modal');
        }

        function openEditModal(btn) {
            var form = document.getElementById('edit-task-form');
            if (form) form.action = btn.dataset.action;
            var idEl = document.getElementById('edit-task-id');
            if (idEl) idEl.value = btn.dataset.id || '';
            var titleEl = document.getElementById('edit-title');
            if (titleEl) titleEl.value = btn.dataset.title || '';
            var descEl = document.getElementById('edit-description');
            if (descEl) descEl.value = btn.dataset.description || '';
            var assigneeEl = document.getElementById('edit-assignee');
            if (assigneeEl) assigneeEl.value = btn.dataset.target || '';
            var prioEl = document.getElementById('edit-priority');
            if (prioEl) prioEl.value = btn.dataset.priority || 'second';
            openModal('edit-task-modal');
        }

        function resetTaskFilters() {
            var searchInput = document.getElementById('filter-search-input');
            var statusSelect = document.getElementById('filter-status-select');
            var prioritySelect = document.getElementById('filter-priority-select');

            if (searchInput) searchInput.value = '';
            if (statusSelect) statusSelect.value = '';
            if (prioritySelect) prioritySelect.value = '';

            updateResetButtonVisibility();
            refreshTasksPage({ background: false });
        }

        document.addEventListener('DOMContentLoaded', function () {
            // 1. فلترة وبحث تلقائي بدون زر تطبيق
            var filterForm = document.getElementById('tasks-filter-form');
            var searchInput = document.getElementById('filter-search-input');
            var statusSelect = document.getElementById('filter-status-select');
            var prioritySelect = document.getElementById('filter-priority-select');

            if (filterForm) {
                filterForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    updateResetButtonVisibility();
                    refreshTasksPage({ background: false });
                });
            }

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    updateResetButtonVisibility();
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(function () {
                        refreshTasksPage({ background: false });
                    }, DEBOUNCE_MS);
                });
            }

            if (statusSelect) {
                statusSelect.addEventListener('change', function () {
                    updateResetButtonVisibility();
                    refreshTasksPage({ background: false });
                });
            }

            if (prioritySelect) {
                prioritySelect.addEventListener('change', function () {
                    updateResetButtonVisibility();
                    refreshTasksPage({ background: false });
                });
            }

            // 2. نموذج رفض المهمة بدون رفرش
            var rejectForm = document.getElementById('reject-form');
            if (rejectForm) {
                rejectForm.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    var ok = await submitFormAjax(rejectForm, 'تم رفض المهمة وحفظ الملاحظة.');
                    if (ok) {
                        activeRejectSelect = null;
                        closeModal('reject-modal');
                    }
                });
            }

            // 3. نموذج إنشاء مهمة جديدة بدون رفرش
            var createForm = document.getElementById('create-task-form');
            if (createForm) {
                createForm.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    var ok = await submitFormAjax(createForm, 'تم إنشاء المهمة بنجاح.');
                    if (ok) {
                        createForm.reset();
                        closeModal('create-task-modal');
                    }
                });
            }

            // 4. نموذج تعديل مهمة بدون رفرش
            var editForm = document.getElementById('edit-task-form');
            if (editForm) {
                editForm.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    var ok = await submitFormAjax(editForm, 'تم حفظ تعديلات المهمة بنجاح.');
                    if (ok) {
                        closeModal('edit-task-modal');
                    }
                });
            }

            // 5. حذف مهمة بدون رفرش (Event Delegation)
            document.addEventListener('submit', async function (e) {
                var form = e.target;
                if (!form || !form.classList.contains('task-delete-form')) return;
                e.preventDefault();
                if (!confirm('هل أنت متأكد من حذف هذه المهمة نهائياً؟')) return;
                await submitFormAjax(form, 'تم حذف المهمة بنجاح.');
            });

            // 6. التنقل بين صفحات Pagination بدون رفرش
            document.addEventListener('click', function (e) {
                var link = e.target.closest('#tasks-pagination a');
                if (!link || !link.href) return;
                e.preventDefault();
                refreshTasksPage({ background: false, url: link.href });
            });

            // 7. مزامنة تلقائية للصفحة كل 5 ثوانٍ وعند الرجوع للتبويب
            setInterval(function () {
                refreshTasksPage({ background: true });
            }, POLL_INTERVAL_MS);

            document.addEventListener('visibilitychange', function () {
                if (!document.hidden) {
                    refreshTasksPage({ background: true });
                }
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                cancelRejectModal();
                closeModal('create-task-modal');
                closeModal('edit-task-modal');
            }
        });

        window.openModal = openModal;
        window.closeModal = closeModal;
        window.handleStatusChange = handleStatusChange;
        window.cancelRejectModal = cancelRejectModal;
        window.openEditModal = openEditModal;
        window.resetTaskFilters = resetTaskFilters;
    })();
</script>
</body>
</html>
