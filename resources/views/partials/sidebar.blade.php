@php
    $style = $style ?? 'tailwind';
    $isCustom = $style === 'custom';

    $isSuperAdmin = auth('superAdmin')->check();
    $isAdmin      = auth('admin')->check();
    $sidebarUser  = auth('superAdmin')->user()
        ?? auth('admin')->user()
        ?? auth('user')->user();

    $canView = fn (?string $perm) => $isSuperAdmin || ! $perm || ($sidebarUser && $sidebarUser->can($perm));

    $mainItems = array_values(array_filter([
        [
            'label'      => 'لوحة التحكم الرئيسية',
            'icon'       => 'dashboard',
            'route'      => 'index',
            'active'     => request()->routeIs('index'),
            'permission' => null,
        ],
        [
            'label'      => 'بنك الكفاءات',
            'icon'       => 'groups',
            'route'      => 'talent.index',
            'active'     => request()->routeIs('talent.*'),
            'permission' => 'talent.view',
        ],
        [
            'label'      => 'بنك المشاريع والبرامج',
            'icon'       => 'folder_managed',
            'route'      => 'projects.index',
            'active'     => request()->routeIs('projects.*'),
            'permission' => 'projects.view',
        ],
        [
            'label'      => 'تقارير العمل',
            'icon'       => 'assessment',
            'route'      => 'reports.index',
            'active'     => request()->routeIs('reports.*'),
            'permission' => 'reports.view',
        ],
        [
            'label'      => 'الاستوديو الإعلامي',
            'icon'       => 'perm_media',
            'route'      => 'attachments.index',
            'active'     => request()->routeIs('attachments.*'),
            'permission' => 'attachments.view',
        ],
        [
            'label'      => 'إدارة المهام',
            'icon'       => 'task_alt',
            'route'      => 'tasks.index',
            'active'     => request()->routeIs('tasks.*'),
            'permission' => 'tasks.view',
        ],
    ], fn ($item) => $canView($item['permission'])));

    $adminItems = array_values(array_filter([
        (($isSuperAdmin || $isAdmin) && $canView('users.view')) ? [
            'label'  => 'إدارة المستخدمين',
            'icon'   => 'manage_accounts',
            'route'  => 'users.index',
            'active' => request()->routeIs('users.*'),
        ] : null,
        $isSuperAdmin ? [
            'label'  => 'إدارة المشرفين',
            'icon'   => 'supervisor_account',
            'route'  => 'admins.index',
            'active' => request()->routeIs('admins.*'),
        ] : null,
        $isSuperAdmin ? [
            'label'  => 'الأدوار والصلاحيات',
            'icon'   => 'admin_panel_settings',
            'route'  => 'roles.index',
            'active' => request()->routeIs('roles.*'),
        ] : null,
        $isSuperAdmin ? [
            'label'  => 'إعدادات النظام',
            'icon'   => 'tune',
            'route'  => 'settings.index',
            'active' => request()->routeIs('settings.*'),
        ] : null,
    ]));
@endphp

@if ($isCustom)
    <div class="sidebar-backdrop hidden no-print" id="sidebar-backdrop" onclick="toggleSidebar()"></div>

    <aside class="sidebar no-print" id="app-sidebar" data-sidebar-style="custom">
        <div>
            <div class="sidebar-brand">
                <a href="{{ route('index') }}" class="brand-group" title="وزارة التنمية الإدارية — منصة الثقافة المؤسسية">
                    <img src="{{ asset('images/ministry_logo.png') }}"
                         alt="وزارة التنمية الإدارية"
                         class="sidebar-ministry-logo"/>
                </a>
                <button aria-label="إغلاق القائمة" class="sidebar-close" onclick="toggleSidebar()" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined">close</span>
                </button>
            </div>

            <div class="sidebar-scope">
                <span>منصة الثقافة المؤسسية</span>
                <span aria-hidden="true" class="material-symbols-outlined">corporate_fare</span>
            </div>

            <nav aria-label="القائمة الرئيسية" class="sidebar-nav">
                @foreach ($mainItems as $item)
                    @if (Route::has($item['route']))
                        <a @if ($item['active']) aria-current="page" @endif
                           class="nav-item {{ $item['active'] ? 'active' : '' }}"
                           href="{{ route($item['route']) }}">
                            <span aria-hidden="true" class="material-symbols-outlined">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endif
                @endforeach

                @if (! empty($adminItems))
                    <div class="nav-divider"></div>
                    @foreach ($adminItems as $item)
                        @if (Route::has($item['route']))
                            <a @if ($item['active']) aria-current="page" @endif
                               class="nav-item {{ $item['active'] ? 'active' : '' }}"
                               href="{{ route($item['route']) }}">
                                <span aria-hidden="true" class="material-symbols-outlined">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endif
                    @endforeach
                @endif
            </nav>
        </div>

        <div class="sidebar-footer">
            <span class="mono">v2.4 • Enterprise</span>
            <span>بنية موحدة</span>
        </div>
    </aside>
@else
    <div class="fixed inset-0 bg-scrim/50 z-40 hidden lg:hidden" id="sidebar-backdrop" onclick="toggleSidebar()"></div>

    <aside class="fixed lg:static inset-y-0 right-0 z-50 w-64 shrink-0 bg-primary text-on-primary flex flex-col justify-between transition-transform duration-surface-enter translate-x-full lg:translate-x-0"
           style="min-height: 100vh;"
           id="app-sidebar"
           data-sidebar-style="tailwind">
        <div class="flex flex-col">
            <div class="h-16 px-gutter-md border-b border-primary-container flex items-center justify-between gap-gutter-sm">
                <a href="{{ route('index') }}" class="flex items-center min-w-0" title="وزارة التنمية الإدارية — منصة الثقافة المؤسسية">
                    <img src="{{ asset('images/ministry_logo.png') }}"
                         alt="وزارة التنمية الإدارية"
                         class="sidebar-ministry-logo"/>
                </a>
                <button aria-label="إغلاق القائمة" class="lg:hidden text-on-primary p-1 rounded hover:bg-primary-container" onclick="toggleSidebar()" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined">close</span>
                </button>
            </div>

            <div class="px-gutter-md py-gutter-sm border-b border-primary-container bg-primary-container/50">
                <div class="flex items-center justify-between text-on-primary-container">
                    <span class="font-label text-label-sm">منصة الثقافة المؤسسية</span>
                    <span aria-hidden="true" class="material-symbols-outlined text-label-lg">corporate_fare</span>
                </div>
            </div>

            <nav aria-label="القائمة الرئيسية" class="p-gutter-sm flex flex-col gap-gutter-xs">
                @foreach ($mainItems as $item)
                    @if (Route::has($item['route']))
                        <a @if ($item['active']) aria-current="page" @endif
                           class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded font-label text-label-lg {{ $item['active'] ? 'bg-secondary text-on-secondary' : 'text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors' }}"
                           href="{{ route($item['route']) }}">
                            <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endif
                @endforeach

                @if (! empty($adminItems))
                    <div class="border-t border-primary-container" style="margin: 6px 0;"></div>
                    @foreach ($adminItems as $item)
                        @if (Route::has($item['route']))
                            <a @if ($item['active']) aria-current="page" @endif
                               class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded font-label text-label-lg {{ $item['active'] ? 'bg-secondary text-on-secondary' : 'text-on-primary-container hover:bg-primary-container hover:text-on-primary transition-colors' }}"
                               href="{{ route($item['route']) }}">
                                <span aria-hidden="true" class="material-symbols-outlined text-headline-sm">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endif
                    @endforeach
                @endif
            </nav>
        </div>

        <div class="p-gutter-md border-t border-primary-container">
            <div class="flex items-center justify-between text-on-primary-container">
                <span class="font-mono text-label-sm">v2.4 • Enterprise</span>
                <span class="font-label text-label-sm">بنية موحدة</span>
            </div>
        </div>
    </aside>
@endif

<script>
    if (typeof window.toggleSidebar !== 'function') {
        window.toggleSidebar = function () {
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;

            if (sidebar.dataset.sidebarStyle === 'custom') {
                sidebar.classList.toggle('open');
            } else {
                sidebar.classList.toggle('translate-x-full');
            }
            backdrop.classList.toggle('hidden');
        };
    }
</script>
<script src="{{ asset('js/live-sync.js') }}"></script>
