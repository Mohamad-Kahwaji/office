<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>إعدادات النظام — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="{{ asset('css/Settings.css') }}" rel="stylesheet"/>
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

    $activeTab = old('_tab', session('active_tab', 'all'));

    $sections = [
        [
            'key'          => 'directorates',
            'title'        => 'المديريات',
            'singular'     => 'مديرية',
            'subtitle'     => 'قائمة المديريات والدوائر المعتمدة في المنصة والمشاريع.',
            'icon'         => 'apartment',
            'placeholder'  => 'مثال: مديرية التنمية الإدارية',
            'store_route'  => 'settings.directorates.store',
            'update_route' => 'settings.directorates.update',
            'delete_route' => 'settings.directorates.destroy',
            'items'        => $directorates,
        ],
        [
            'key'          => 'qualifications',
            'title'        => 'المؤهلات العلمية',
            'singular'     => 'مؤهل علمي',
            'subtitle'     => 'الدرجات والشهادات الأكاديمية المعتمدة في بنك الكفاءات.',
            'icon'         => 'school',
            'placeholder'  => 'مثال: إجازة في الهندسة المعلوماتية / ماجستير إدارة أعمال',
            'store_route'  => 'settings.qualifications.store',
            'update_route' => 'settings.qualifications.update',
            'delete_route' => 'settings.qualifications.destroy',
            'items'        => $qualifications,
        ],
        [
            'key'          => 'skills',
            'title'        => 'المهارات',
            'singular'     => 'مهارة',
            'subtitle'     => 'المهارات الفنية والإدارية والقيادية المتاحة لتصنيف الكفاءات.',
            'icon'         => 'psychology',
            'placeholder'  => 'مثال: إدارة المشاريع / تحليل البيانات / التخطيط الاستراتيجي',
            'store_route'  => 'settings.skills.store',
            'update_route' => 'settings.skills.update',
            'delete_route' => 'settings.skills.destroy',
            'items'        => $skills,
        ],
        [
            'key'          => 'specializations',
            'title'        => 'الاختصاصات',
            'singular'     => 'اختصاص',
            'subtitle'     => 'التخصصات العلمية والمهنية المعتمدة في ملفات الكفاءات.',
            'icon'         => 'category',
            'placeholder'  => 'مثال: هندسة برمجيات / موارد بشرية / قانون إداري',
            'store_route'  => 'settings.specializations.store',
            'update_route' => 'settings.specializations.update',
            'delete_route' => 'settings.specializations.destroy',
            'items'        => $specializations,
        ],
    ];

    $totalAll = collect($sections)->sum(fn ($s) => $s['items']->count());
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
                    <input id="settings-search"
                           oninput="filterSettingsRows()"
                           class="search-input"
                           placeholder="ابحث داخل المديريات، المؤهلات، المهارات، الاختصاصات..."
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
                        <span>إعدادات النظام</span>
                    </nav>
                    <h1 class="page-title">إعدادات النظام والبيانات المرجعية</h1>
                    <p class="page-subtitle">إدارة المديريات، المؤهلات العلمية، المهارات، والاختصاصات من صفحة موحدة مع إمكانية الإضافة والتعديل المباشر والحذف.</p>
                </div>

                <span class="header-badge">
                    <span aria-hidden="true" class="material-symbols-outlined">tune</span>
                    <span>إجمالي العناصر: {{ $totalAll }}</span>
                </span>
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

            <!-- بطاقات الإحصائيات السريعة (النقر على البطاقة يفتح القسم مباشرة) -->
            <section class="kpi-grid">
                @foreach ($sections as $sec)
                    <button type="button"
                            class="kpi-card {{ $activeTab === $sec['key'] ? 'kpi-card-active' : '' }}"
                            data-kpi-tab="{{ $sec['key'] }}"
                            onclick="switchSectionTab('{{ $sec['key'] }}')">
                        <div class="kpi-icon">
                            <span aria-hidden="true" class="material-symbols-outlined">{{ $sec['icon'] }}</span>
                        </div>
                        <div class="kpi-meta">
                            <span class="kpi-label">{{ $sec['title'] }}</span>
                            <span class="kpi-value">{{ $sec['items']->count() }}</span>
                        </div>
                    </button>
                @endforeach
            </section>

            <!-- شريط التصفية بين عرض الكل أو قسم واحد -->
            <nav class="tabs-bar" role="tablist" aria-label="أقسام الإعدادات">
                <button type="button"
                        role="tab"
                        class="tab-btn {{ $activeTab === 'all' ? 'active' : '' }}"
                        data-tab="all"
                        onclick="switchSectionTab('all')">
                    <span aria-hidden="true" class="material-symbols-outlined">grid_view</span>
                    <span>عرض جميع الأقسام</span>
                    <span class="tab-badge">{{ $totalAll }}</span>
                </button>

                @foreach ($sections as $sec)
                    <button type="button"
                            role="tab"
                            class="tab-btn {{ $activeTab === $sec['key'] ? 'active' : '' }}"
                            data-tab="{{ $sec['key'] }}"
                            onclick="switchSectionTab('{{ $sec['key'] }}')">
                        <span aria-hidden="true" class="material-symbols-outlined">{{ $sec['icon'] }}</span>
                        <span>{{ $sec['title'] }}</span>
                        <span class="tab-badge">{{ $sec['items']->count() }}</span>
                    </button>
                @endforeach
            </nav>

            <!-- الأقسام الأربعة -->
            <div class="sections-stack">
                @foreach ($sections as $sec)
                    <section id="section-{{ $sec['key'] }}"
                             class="settings-panel {{ ($activeTab === 'all' || $activeTab === $sec['key']) ? '' : 'hidden' }}"
                             data-section="{{ $sec['key'] }}">

                        <!-- ترويسة القسم -->
                        <div class="panel-header">
                            <div class="panel-heading-group">
                                <div class="panel-icon">
                                    <span aria-hidden="true" class="material-symbols-outlined">{{ $sec['icon'] }}</span>
                                </div>
                                <div>
                                    <h2 class="panel-title">{{ $sec['title'] }}</h2>
                                    <p class="panel-subtitle">{{ $sec['subtitle'] }}</p>
                                </div>
                            </div>

                            <div class="panel-header-actions">
                                <span class="count-pill">{{ $sec['items']->count() }} سجل</span>
                                <button type="button"
                                        class="btn btn-secondary btn-sm"
                                        onclick="toggleSectionEditMode('{{ $sec['key'] }}', this)">
                                    <span aria-hidden="true" class="material-symbols-outlined">edit_note</span>
                                    <span class="toggle-edit-label">وضع تعديل القسم</span>
                                </button>
                            </div>
                        </div>

                        <!-- نموذج الإضافة الخاص بالقسم -->
                        <form action="{{ route($sec['store_route']) }}" method="POST" class="add-bar">
                            @csrf
                            <input type="hidden" name="_tab" value="{{ $sec['key'] }}"/>

                            <div class="add-field-wrap">
                                <label for="add-input-{{ $sec['key'] }}" class="sr-only">إضافة {{ $sec['singular'] }} جديدة</label>
                                <input id="add-input-{{ $sec['key'] }}"
                                       name="name"
                                       type="text"
                                       class="form-input"
                                       value="{{ old('_tab') === $sec['key'] && ! old('_edit_row') ? old('name') : '' }}"
                                       placeholder="أضف {{ $sec['singular'] }} — {{ $sec['placeholder'] }}"
                                       required/>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <span aria-hidden="true" class="material-symbols-outlined">add</span>
                                <span>إضافة {{ $sec['singular'] }}</span>
                            </button>
                        </form>

                        <!-- جدول البيانات المخزنة في القسم -->
                        <div class="table-wrapper">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th style="width: 7%;">#</th>
                                        <th style="width: 53%;">الاسم</th>
                                        <th style="width: 16%;">تاريخ الإضافة</th>
                                        <th style="width: 24%;">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($sec['items'] as $index => $item)
                                        @php
                                            $rowKey = $sec['key'] . '-' . $item->id;
                                            $isReopenEdit = old('_edit_row') === $rowKey;
                                        @endphp
                                        <tr id="row-{{ $rowKey }}"
                                            class="settings-row {{ $isReopenEdit ? 'is-editing' : '' }}"
                                            data-section="{{ $sec['key'] }}"
                                            data-row-key="{{ $rowKey }}">
                                            <td class="mono text-muted">{{ $index + 1 }}</td>

                                            <td>
                                                <!-- وضع العرض -->
                                                <div class="view-mode {{ $isReopenEdit ? 'hidden' : '' }}">
                                                    <strong class="item-name">{{ $item->name }}</strong>
                                                </div>

                                                <!-- وضع التعديل المباشر -->
                                                <form id="edit-form-{{ $rowKey }}"
                                                      action="{{ route($sec['update_route'], $item->id) }}"
                                                      method="POST"
                                                      class="edit-mode inline-edit-form {{ $isReopenEdit ? '' : 'hidden' }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="_tab" value="{{ $sec['key'] }}"/>
                                                    <input type="hidden" name="_edit_row" value="{{ $rowKey }}"/>
                                                    <input type="text"
                                                           name="name"
                                                           class="form-input form-input-sm"
                                                           value="{{ $isReopenEdit ? old('name') : $item->name }}"
                                                           data-original="{{ $item->name }}"
                                                           required/>
                                                </form>
                                            </td>

                                            <td class="mono text-muted">
                                                {{ $item->created_at?->format('Y-m-d') ?? '—' }}
                                            </td>

                                            <td>
                                                <!-- أزرار وضع العرض -->
                                                <div class="view-mode actions-group {{ $isReopenEdit ? 'hidden' : '' }}">
                                                    <button type="button"
                                                            class="btn btn-outline btn-sm"
                                                            onclick="enableRowEdit('{{ $rowKey }}')">
                                                        <span aria-hidden="true" class="material-symbols-outlined">edit</span>
                                                        <span>تعديل</span>
                                                    </button>

                                                    <form action="{{ route($sec['delete_route'], $item->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('هل أنت متأكد من حذف «{{ addslashes($item->name) }}»؟');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            <span aria-hidden="true" class="material-symbols-outlined">delete</span>
                                                            <span>حذف</span>
                                                        </button>
                                                    </form>
                                                </div>

                                                <!-- أزرار وضع التعديل -->
                                                <div class="edit-mode actions-group {{ $isReopenEdit ? '' : 'hidden' }}">
                                                    <button type="submit"
                                                            form="edit-form-{{ $rowKey }}"
                                                            class="btn btn-success btn-sm">
                                                        <span aria-hidden="true" class="material-symbols-outlined">check</span>
                                                        <span>حفظ</span>
                                                    </button>

                                                    <button type="button"
                                                            class="btn btn-outline btn-sm"
                                                            onclick="cancelRowEdit('{{ $rowKey }}')">
                                                        <span aria-hidden="true" class="material-symbols-outlined">close</span>
                                                        <span>إلغاء</span>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="empty-cell">
                                                لا توجد بيانات مسجلة في قسم «{{ $sec['title'] }}» بعد. أضف أول عنصر من الحقل بالأعلى.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>
                @endforeach
            </div>
        </main>
    </div>
</div>

<script>
    let currentTab = '{{ $activeTab }}';

    function switchSectionTab(tabKey) {
        currentTab = tabKey;

        document.querySelectorAll('.settings-panel').forEach((panel) => {
            const show = tabKey === 'all' || panel.dataset.section === tabKey;
            panel.classList.toggle('hidden', !show);
        });

        document.querySelectorAll('.tab-btn').forEach((btn) => {
            btn.classList.toggle('active', btn.dataset.tab === tabKey);
        });

        document.querySelectorAll('.kpi-card').forEach((card) => {
            card.classList.toggle('kpi-card-active', card.dataset.kpiTab === tabKey);
        });

        filterSettingsRows();
    }

    function enableRowEdit(rowKey) {
        const row = document.getElementById(`row-${rowKey}`);
        if (!row) return;

        row.classList.add('is-editing');
        row.querySelectorAll('.view-mode').forEach((el) => el.classList.add('hidden'));
        row.querySelectorAll('.edit-mode').forEach((el) => el.classList.remove('hidden'));

        const input = row.querySelector('input[name="name"]');
        if (input) {
            input.focus();
            input.select();
        }
    }

    function cancelRowEdit(rowKey) {
        const row = document.getElementById(`row-${rowKey}`);
        if (!row) return;

        const input = row.querySelector('input[name="name"]');
        if (input && input.dataset.original !== undefined) {
            input.value = input.dataset.original;
        }

        row.classList.remove('is-editing');
        row.querySelectorAll('.edit-mode').forEach((el) => el.classList.add('hidden'));
        row.querySelectorAll('.view-mode').forEach((el) => el.classList.remove('hidden'));
    }

    function toggleSectionEditMode(sectionKey, btn) {
        const panel = document.getElementById(`section-${sectionKey}`);
        if (!panel) return;

        const rows = Array.from(panel.querySelectorAll('.settings-row'));
        if (rows.length === 0) return;

        const isActive = panel.dataset.bulkEdit === '1';
        panel.dataset.bulkEdit = isActive ? '0' : '1';

        rows.forEach((row) => {
            const key = row.dataset.rowKey;
            if (isActive) {
                cancelRowEdit(key);
            } else {
                row.classList.add('is-editing');
                row.querySelectorAll('.view-mode').forEach((el) => el.classList.add('hidden'));
                row.querySelectorAll('.edit-mode').forEach((el) => el.classList.remove('hidden'));
            }
        });

        const label = btn.querySelector('.toggle-edit-label');
        if (label) {
            label.textContent = isActive ? 'وضع تعديل القسم' : 'إنهاء تعديل القسم';
        }
    }

    function filterSettingsRows() {
        const query = (document.getElementById('settings-search')?.value || '').trim().toLowerCase();

        document.querySelectorAll('.settings-panel:not(.hidden)').forEach((panel) => {
            panel.querySelectorAll('.settings-row').forEach((row) => {
                const nameText = row.querySelector('.item-name')?.textContent.toLowerCase() || '';
                const inputVal = row.querySelector('input[name="name"]')?.value.toLowerCase() || '';
                const match = !query || nameText.includes(query) || inputVal.includes(query);
                row.style.display = match ? '' : 'none';
            });
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.settings-row.is-editing').forEach((row) => {
                cancelRowEdit(row.dataset.rowKey);
            });
        }
    });
</script>
</body>
</html>
