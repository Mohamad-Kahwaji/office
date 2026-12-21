<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>الاستوديو الإعلامي والمرفقات — منصة الثقافة المؤسسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700&amp;family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
    <link href="{{ asset('css/attachments.css') }}" rel="stylesheet"/>
</head>
<body class="bg-surface text-on-surface font-body min-h-screen">

@php
    $authUser = auth('superAdmin')->user()
        ?? auth('admin')->user()
        ?? auth('user')->user();

    $roleLabel = match (true) {
        auth('superAdmin')->check() => 'مدير النظام',
        auth('admin')->check()      => 'مشرف',
        default                     => 'مستخدم',
    };

    $openAddCard = $errors->createAttachment->any();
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
                <a aria-current="page" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-secondary text-on-secondary font-label text-label-lg" href="{{ route('attachments.index') }}">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">perm_media</span>
                    <span>الاستوديو الإعلامي</span>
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
                    <input id="media-search" oninput="filterMediaRows()" class="w-full pr-10 pl-3 py-2 bg-surface-container-low border border-outline-variant rounded text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:border-secondary focus:ring-secondary" placeholder="ابحث بالاسم أو التفاصيل..." type="search"/>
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
            <!-- عنوان الصفحة وزر الإضافة -->
            <section class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
                <div>
                    <nav aria-label="مسار الصفحة" class="font-label text-label-md text-on-surface-variant">
                        <a class="hover:text-secondary" href="{{ route('index') }}">لوحة التحكم</a> / <span>الاستوديو الإعلامي</span>
                    </nav>
                    <h1 class="font-headline text-headline-lg text-primary">الاستوديو الإعلامي والمرفقات</h1>
                    <p class="font-body text-body-md text-on-surface-variant">إدارة الملفات الإعلامية والوثائق المرتبطة بروابط Google Drive ومعاينتها أو تحميلها مباشرة.</p>
                </div>

                <button type="button"
                        onclick="openAddCard()"
                        class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm bg-secondary text-on-secondary rounded font-label text-label-lg hover:bg-secondary-hover transition-colors cursor-pointer">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">add_circle</span>
                    <span>إضافة ملف جديد</span>
                </button>
            </section>

            <!-- رسائل النجاح والأخطاء -->
            @if (session('success'))
                <div class="alert-success" role="alert">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->updateAttachment->any())
                <div class="alert-error" role="alert">
                    <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">error</span>
                    <div>
                        @foreach ($errors->updateAttachment->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- جدول الميديا والمرفقات -->
            <section class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden">
                <div class="p-gutter-md border-b border-outline-variant bg-surface-container-low flex items-center justify-between gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm">
                        <span aria-hidden="true" class="material-symbols-outlined text-primary">folder_open</span>
                        <h2 class="font-headline text-headline-sm text-primary">قائمة الملفات والروابط</h2>
                    </div>
                    <span class="count-pill" id="media-count-pill">الإجمالي: {{ $attachments->count() }}</span>
                </div>

                <div class="table-wrapper">
                    <table class="media-table">
                        <thead>
                            <tr>
                                <th style="width: 22%;">اسم الملف</th>
                                <th style="width: 28%;">التفاصيل</th>
                                <th style="width: 26%;">ملف Google Drive</th>
                                <th style="width: 24%;">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="media-table-body">
                            @forelse ($attachments as $attachment)
                                <tr class="media-row" data-id="{{ $attachment->id }}">
                                    <!-- عمود الاسم -->
                                    <td>
                                        <span class="view-mode font-label text-on-surface font-semibold" data-field="name">
                                            {{ $attachment->name }}
                                        </span>
                                        <input
                                            type="text"
                                            name="name"
                                            form="edit-form-{{ $attachment->id }}"
                                            value="{{ $attachment->name }}"
                                            data-original="{{ $attachment->name }}"
                                            class="edit-mode hidden inline-input"
                                            required
                                        />
                                    </td>

                                    <!-- عمود التفاصيل -->
                                    <td>
                                        <span class="view-mode text-body-sm text-on-surface-variant" data-field="details">
                                            {{ $attachment->details ?: '—' }}
                                        </span>
                                        <input
                                            type="text"
                                            name="details"
                                            form="edit-form-{{ $attachment->id }}"
                                            value="{{ $attachment->details }}"
                                            data-original="{{ $attachment->details }}"
                                            placeholder="التفاصيل (اختياري)"
                                            class="edit-mode hidden inline-input"
                                        />
                                    </td>

                                    <!-- عمود رابط درايف (معاينة + تحميل مباشر) -->
                                    <td>
                                        <div class="view-mode drive-actions">
                                            <a href="{{ $attachment->drive_url }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="drive-link"
                                               title="معاينة الملف على Google Drive">
                                                <span aria-hidden="true" class="material-symbols-outlined">visibility</span>
                                                <span>معاينة</span>
                                            </a>

                                            <a href="{{ $attachment->download_url }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="drive-download-link"
                                               title="تحميل الملف مباشرة">
                                                <span aria-hidden="true" class="material-symbols-outlined">download</span>
                                                <span>تحميل</span>
                                            </a>
                                        </div>

                                        <input
                                            type="url"
                                            dir="ltr"
                                            name="drive_url"
                                            form="edit-form-{{ $attachment->id }}"
                                            value="{{ $attachment->drive_url }}"
                                            data-original="{{ $attachment->drive_url }}"
                                            placeholder="https://drive.google.com/..."
                                            class="edit-mode hidden inline-input text-left"
                                            required
                                        />
                                    </td>

                                    <!-- عمود الإجراءات -->
                                    <td>
                                        <!-- فورم التحديث المخفي المرتبط بحقول السطر -->
                                        <form id="edit-form-{{ $attachment->id }}"
                                              action="{{ route('attachments.update', $attachment->id) }}"
                                              method="POST"
                                              class="hidden">
                                            @csrf
                                            @method('PUT')
                                        </form>

                                        <!-- أزرار الوضع العادي: تعديل + حذف -->
                                        <div class="view-mode actions-group">
                                            <button type="button"
                                                    onclick="enableRowEdit({{ $attachment->id }})"
                                                    class="btn-action btn-edit">
                                                <span aria-hidden="true" class="material-symbols-outlined">edit</span>
                                                <span>تعديل</span>
                                            </button>

                                            <form action="{{ route('attachments.destroy', $attachment->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('هل أنت متأكد من حذف هذا الملف؟');"
                                                  class="inline-flex">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-delete">
                                                    <span aria-hidden="true" class="material-symbols-outlined">delete</span>
                                                    <span>حذف</span>
                                                </button>
                                            </form>
                                        </div>

                                        <!-- أزرار وضع التعديل: حفظ + إلغاء -->
                                        <div class="edit-mode hidden actions-group">
                                            <button type="submit"
                                                    form="edit-form-{{ $attachment->id }}"
                                                    class="btn-action btn-save">
                                                <span aria-hidden="true" class="material-symbols-outlined">check</span>
                                                <span>حفظ</span>
                                            </button>

                                            <button type="button"
                                                    onclick="cancelRowEdit({{ $attachment->id }})"
                                                    class="btn-action btn-cancel">
                                                <span aria-hidden="true" class="material-symbols-outlined">close</span>
                                                <span>إلغاء</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr id="empty-initial-row">
                                    <td colspan="4" class="empty-cell">
                                        لا توجد ملفات مضافة بعد. اضغط على «إضافة ملف جديد» للبدء.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <p id="search-empty-msg" class="empty-cell hidden">لا توجد نتائج مطابقة للبحث.</p>
            </section>
        </main>
    </div>
</div>

<!-- كارد الإضافة الصغير -->
<div id="add-media-overlay"
     class="modal-overlay {{ $openAddCard ? '' : 'hidden' }}"
     onclick="handleOverlayClick(event)">
    <div class="add-card" role="dialog" aria-modal="true" aria-labelledby="add-card-title">
        <header class="add-card-header">
            <div class="flex items-center gap-gutter-sm">
                <span aria-hidden="true" class="material-symbols-outlined text-secondary">note_add</span>
                <h2 id="add-card-title" class="font-headline text-headline-sm text-primary">إضافة ملف ميديا جديد</h2>
            </div>
            <button type="button" onclick="closeAddCard()" class="icon-close-btn" aria-label="إغلاق">
                <span aria-hidden="true" class="material-symbols-outlined">close</span>
            </button>
        </header>

        <form id="add-media-form" action="{{ route('attachments.store') }}" method="POST" class="add-card-body">
            @csrf

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">اسم الملف *</span>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="مثال: تقرير الفعالية السنوية"
                    class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary"
                    required
                />
                @error('name', 'createAttachment')
                    <small class="text-body-sm text-error">{{ $message }}</small>
                @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">التفاصيل</span>
                <textarea
                    name="details"
                    rows="3"
                    placeholder="وصف مختصر أو ملاحظات حول الملف..."
                    class="rounded border-outline-variant text-body-md focus:border-secondary focus:ring-secondary"
                >{{ old('details') }}</textarea>
                @error('details', 'createAttachment')
                    <small class="text-body-sm text-error">{{ $message }}</small>
                @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">رابط Google Drive *</span>
                <input
                    type="url"
                    dir="ltr"
                    name="drive_url"
                    value="{{ old('drive_url') }}"
                    placeholder="https://drive.google.com/file/d/..."
                    class="rounded border-outline-variant text-body-md text-left focus:border-secondary focus:ring-secondary"
                    required
                />
                <small class="text-body-sm text-on-surface-variant">تأكد من ضبط صلاحية الملف على «أي شخص لديه الرابط» ليعمل التحميل المباشر.</small>
                @error('drive_url', 'createAttachment')
                    <small class="text-body-sm text-error">{{ $message }}</small>
                @enderror
            </label>

            <footer class="add-card-footer">
                <button type="button" onclick="closeAddCard()" class="btn-outline">إلغاء</button>
                <button type="submit" class="btn-primary">
                    <span aria-hidden="true" class="material-symbols-outlined text-label-lg">save</span>
                    <span>حفظ</span>
                </button>
            </footer>
        </form>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('app-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('translate-x-full');
        backdrop.classList.toggle('hidden');
    }

    function openAddCard() {
        const overlay = document.getElementById('add-media-overlay');
        overlay.classList.remove('hidden');
        const firstInput = overlay.querySelector('input[name="name"]');
        if (firstInput) firstInput.focus();
    }

    function closeAddCard() {
        const overlay = document.getElementById('add-media-overlay');
        overlay.classList.add('hidden');
    }

    function handleOverlayClick(event) {
        if (event.target.id === 'add-media-overlay') {
            closeAddCard();
        }
    }

    function enableRowEdit(id) {
        document.querySelectorAll('.media-row.is-editing').forEach((otherRow) => {
            cancelRowEdit(otherRow.dataset.id);
        });

        const row = document.querySelector(`.media-row[data-id="${id}"]`);
        if (!row) return;

        row.classList.add('is-editing');
        row.querySelectorAll('.view-mode').forEach((el) => el.classList.add('hidden'));
        row.querySelectorAll('.edit-mode').forEach((el) => el.classList.remove('hidden'));

        const firstInput = row.querySelector('input[name="name"]');
        if (firstInput) firstInput.focus();
    }

    function cancelRowEdit(id) {
        const row = document.querySelector(`.media-row[data-id="${id}"]`);
        if (!row) return;

        row.querySelectorAll('.inline-input').forEach((input) => {
            input.value = input.dataset.original ?? '';
        });

        row.classList.remove('is-editing');
        row.querySelectorAll('.edit-mode').forEach((el) => el.classList.add('hidden'));
        row.querySelectorAll('.view-mode').forEach((el) => el.classList.remove('hidden'));
    }

    function filterMediaRows() {
        const query = (document.getElementById('media-search')?.value || '').trim().toLowerCase();
        const rows = Array.from(document.querySelectorAll('.media-row'));
        let visible = 0;

        rows.forEach((row) => {
            const matches = !query || row.textContent.toLowerCase().includes(query);
            row.style.display = matches ? '' : 'none';
            if (matches) visible++;
        });

        const emptyMsg = document.getElementById('search-empty-msg');
        if (emptyMsg && rows.length > 0) {
            emptyMsg.classList.toggle('hidden', visible > 0);
        }

        const pill = document.getElementById('media-count-pill');
        if (pill) {
            pill.textContent = `الإجمالي: ${visible}`;
        }
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAddCard();
        }
    });
</script>
</body>
</html>
