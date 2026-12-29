<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('q', ''));

        $authUser = auth('superAdmin')->user()
            ?? auth('admin')->user()
            ?? auth('user')->user();

        // 1. الكفاءات
        $talentsTotal = $this->safeCount('talent');
        $talentsAccepted = Schema::hasTable('talent') && Schema::hasColumn('talent', 'status')
            ? DB::table('talent')->where('status', 'accept')->count()
            : 0;
        $talentsGrowth = $talentsTotal > 0
            ? round(($talentsAccepted / $talentsTotal) * 100) . '% مقبول'
            : '—';

        // 2. المشاريع والمديريات
        $projectsTotal = $this->safeCount('projects');
        $directoratesCount = $this->safeCount('directorates');

        $projectsActive = $this->countByStatuses('projects', 'status', ['active', 'in_progress', 'ongoing', 'نشط', 'قيد التنفيذ']);
        $projectsArchived = $this->countByStatuses('projects', 'status', ['archived', 'completed', 'done', 'deferred', 'مؤرشف', 'مكتمل', 'مؤجل']);

        // 3. التقارير
        $reportsTotal = $this->safeCount('monthly_reports');
        $reportsApproved = $this->countByStatuses('monthly_reports', 'status', ['approved', 'معتمد']);

        // 4. الملفات الإعلامية
        $attachmentsTotal = $this->safeCount('attachments');

        // 5. المهام
        $tasksTotal = $this->safeCount('tasks');
        $tasksCompleted = $this->countByStatuses('tasks', 'status', ['completed', 'done', 'approved', 'مكتمل', 'مكتملة', 'معتمد']);
        $tasksPending = $this->countByStatuses('tasks', 'status', ['pending', 'in_progress', 'review', 'under_review', 'قيد الانتظار', 'قيد المراجعة']);

        $tasksOverdue = 0;
        if (Schema::hasTable('tasks')) {
            $query = DB::table('tasks');
            if (Schema::hasColumn('tasks', 'due_date')) {
                $query->whereNotNull('due_date')->where('due_date', '<', now());
                if (Schema::hasColumn('tasks', 'status')) {
                    $query->whereNotIn('status', ['completed', 'done', 'approved', 'archived', 'مكتمل', 'مكتملة', 'معتمد']);
                }
                $tasksOverdue = $query->count();
            } elseif (Schema::hasColumn('tasks', 'status')) {
                $tasksOverdue = DB::table('tasks')->whereIn('status', ['overdue', 'late', 'متأخر', 'متأخرة'])->count();
            }
        }

        $tasksCompletionRate = $tasksTotal > 0
            ? round(($tasksCompleted / $tasksTotal) * 100) . '% إنجاز'
            : '0% إنجاز';

        $stats = [
            'talents_total'         => $talentsTotal,
            'talents_growth'        => $talentsGrowth,
            'projects_total'        => $projectsTotal,
            'directorates_count'    => $directoratesCount,
            'projects_active'       => $projectsActive,
            'projects_archived'     => $projectsArchived,
            'reports_total'         => $reportsTotal,
            'reports_approved'      => $reportsApproved,
            'attachments_total'     => $attachmentsTotal,
            'tasks_total'           => $tasksTotal,
            'tasks_completed'       => $tasksCompleted,
            'tasks_completion_rate' => $tasksCompletionRate,
            'tasks_pending'         => $tasksPending,
            'tasks_overdue'         => $tasksOverdue,
        ];

        // 6. نسب إنجاز المشاريع حسب المديريات
        $directorateProgress = $this->buildDirectorateProgress();

        // 7. بيانات الرسم الدائري للمهام (محيط r=46 هو 2 * pi * 46 ≈ 289.03)
        $circumference = 2 * pi() * 46;
        $chartTotal = max(0, $tasksCompleted + $tasksPending + $tasksOverdue);

        $completedLen = $chartTotal > 0 ? ($tasksCompleted / $chartTotal) * $circumference : 0;
        $pendingLen   = $chartTotal > 0 ? ($tasksPending / $chartTotal) * $circumference : 0;
        $overdueLen   = $chartTotal > 0 ? ($tasksOverdue / $chartTotal) * $circumference : 0;

        $taskChart = [
            'total'          => $tasksTotal,
            'completed'      => $tasksCompleted,
            'pending'        => $tasksPending,
            'overdue'        => $tasksOverdue,
            'circumference'  => round($circumference, 2),
            'completed_dash' => round($completedLen, 2) . ' ' . round($circumference, 2),
            'pending_dash'   => round($pendingLen, 2) . ' ' . round($circumference, 2),
            'pending_offset' => -round($completedLen, 2),
            'overdue_dash'   => round($overdueLen, 2) . ' ' . round($circumference, 2),
            'overdue_offset' => -round($completedLen + $pendingLen, 2),
        ];

        // 8. النشاطات الأخيرة
        $recentActivities = $this->buildRecentActivities($search);

        // 9. المواعيد النهائية القادمة
        $upcomingDeadlines = $this->buildUpcomingDeadlines($search);

        // 10. الإشعارات
        $unreadNotificationsCount = 0;
        $recentNotifications = collect();

        if ($authUser && Schema::hasTable('notifications')) {
            $notifQuery = DB::table('notifications')
                ->where('notifiable_id', $authUser->id)
                ->where('notifiable_type', get_class($authUser));

            $unreadNotificationsCount = (clone $notifQuery)->whereNull('read_at')->count();

            $recentNotifications = (clone $notifQuery)
                ->latest('created_at')
                ->limit(5)
                ->get()
                ->map(function ($row) {
                    $data = json_decode($row->data ?? '{}', true) ?: [];
                    return [
                        'title' => $data['title'] ?? $data['message'] ?? 'إشعار جديد',
                        'time'  => $row->created_at ? \Carbon\Carbon::parse($row->created_at)->diffForHumans() : '',
                    ];
                });
        }

        return view('ExecutiveDashboard', compact(
            'search',
            'stats',
            'directorateProgress',
            'taskChart',
            'recentActivities',
            'upcomingDeadlines',
            'recentNotifications',
            'unreadNotificationsCount'
        ));
    }

    private function safeCount(string $table): int
    {
        return Schema::hasTable($table) ? DB::table($table)->count() : 0;
    }

    private function countByStatuses(string $table, string $column, array $statuses): int
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return 0;
        }

        return DB::table($table)->whereIn($column, $statuses)->count();
    }

    private function buildDirectorateProgress(): array
    {
        $defaults = [
            ['name' => 'إدارة الثقافة المؤسسية', 'progress' => 0, 'color' => 'bg-secondary'],
            ['name' => 'مديرية الموارد البشرية والتطوير', 'progress' => 0, 'color' => 'bg-primary-container'],
            ['name' => 'مديرية الاتصال المؤسسي والإعلام', 'progress' => 0, 'color' => 'bg-tertiary'],
            ['name' => 'مديرية التميز المؤسسي والجودة', 'progress' => 0, 'color' => 'bg-secondary'],
        ];

        if (! Schema::hasTable('directorates') || ! Schema::hasTable('projects')) {
            return $defaults;
        }

        $hasProgressCol = Schema::hasColumn('projects', 'progress');
        $hasDirFk = Schema::hasColumn('projects', 'directorate_id');

        if (! $hasDirFk) {
            return $defaults;
        }

        $colors = ['bg-secondary', 'bg-primary-container', 'bg-tertiary', 'bg-secondary'];

        $rows = DB::table('directorates')
            ->leftJoin('projects', 'projects.directorate_id', '=', 'directorates.id')
            ->select(
                'directorates.name',
                $hasProgressCol
                    ? DB::raw('COALESCE(ROUND(AVG(projects.progress)), 0) as progress')
                    : DB::raw('0 as progress')
            )
            ->groupBy('directorates.id', 'directorates.name')
            ->orderBy('directorates.id')
            ->limit(6)
            ->get();

        if ($rows->isEmpty()) {
            return $defaults;
        }

        return $rows->values()->map(function ($row, $i) use ($colors) {
            return [
                'name'     => $row->name,
                'progress' => max(0, min(100, (int) $row->progress)),
                'color'    => $colors[$i % count($colors)],
            ];
        })->all();
    }

    private function buildRecentActivities(string $search = ''): array
    {
        $items = [];

        if (Schema::hasTable('talent')) {
            $q = DB::table('talent')->latest('created_at')->limit(3);
            if ($search !== '' && Schema::hasColumn('talent', 'full_name')) {
                $q->where('full_name', 'like', "%{$search}%");
            }
            foreach ($q->get() as $row) {
                $items[] = [
                    'title' => 'إضافة كفاءة: ' . ($row->full_name ?? 'سجل'),
                    'time'  => $row->created_at ? \Carbon\Carbon::parse($row->created_at)->diffForHumans() : '',
                ];
            }
        }

        if (Schema::hasTable('monthly_reports')) {
            $q = DB::table('monthly_reports')->latest('created_at')->limit(3);
            if ($search !== '' && Schema::hasColumn('monthly_reports', 'report_period')) {
                $q->where('report_period', 'like', "%{$search}%");
            }
            foreach ($q->get() as $row) {
                $items[] = [
                    'title' => 'تقرير شهري: ' . ($row->report_period ?? ('#' . $row->id)),
                    'time'  => $row->created_at ? \Carbon\Carbon::parse($row->created_at)->diffForHumans() : '',
                ];
            }
        }

        return array_slice($items, 0, 5);
    }

    private function buildUpcomingDeadlines(string $search = ''): array
    {
        if (! Schema::hasTable('tasks') || ! Schema::hasColumn('tasks', 'due_date')) {
            return [];
        }

        $q = DB::table('tasks')
            ->whereNotNull('due_date')
            ->where('due_date', '>=', now())
            ->orderBy('due_date')
            ->limit(5);

        if ($search !== '' && Schema::hasColumn('tasks', 'title')) {
            $q->where('title', 'like', "%{$search}%");
        }

        return $q->get()->map(function ($row) {
            return [
                'title' => $row->title ?? ('مهمة #' . $row->id),
                'date'  => \Carbon\Carbon::parse($row->due_date)->format('Y-m-d'),
            ];
        })->all();
    }
}
