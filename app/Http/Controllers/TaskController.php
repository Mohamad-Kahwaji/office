<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $actor        = $this->resolveCurrentActor();
        $isSuperAdmin = $actor['role'] === 'superAdmin';

        // تحديد نطاق الرؤية: السوبر أدمن يشوف الكل، الأدمن والمستخدم يشوفوا مهامهم فقط
        $baseQuery = Task::query();
        if (! $isSuperAdmin) {
            $baseQuery->where('assignee_type', get_class($actor['model']))
                ->where('assignee_id', $actor['model']->id);
        }

        // إحصائيات البطاقات العلوية من كامل النطاق (قبل الـ Pagination)
        $stats = [
            'total'       => (clone $baseQuery)->count(),
            'pending'     => (clone $baseQuery)->where('status', 'pending')->count(),
            'in_progress' => (clone $baseQuery)->where('status', 'in_progress')->count(),
            'completed'   => (clone $baseQuery)->where('status', 'completed')->count(),
            'rejected'    => (clone $baseQuery)->where('status', 'rejected')->count(),
        ];

        // فلاتر اختيارية (الحالة، الأولوية، البحث)
        $query = (clone $baseQuery)->with('assignee');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->string('priority'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // ترتيب ذكي: المستعجل وأولوية أولى أولاً، ثم الأحدث
        $tasks = $query
            ->orderByRaw("FIELD(priority, 'urgent', 'first', 'second', 'third')")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // قوائم اختيار الموظفين للسوبر أدمن فقط
        $admins = $isSuperAdmin ? Admin::select('id', 'name')->orderBy('name')->get() : collect();
        $users  = $isSuperAdmin ? User::select('id', 'name')->orderBy('name')->get() : collect();

        return view('TaskManagement', compact('tasks', 'stats', 'admins', 'users', 'isSuperAdmin'));
    }

    /**
     * إنشاء مهمة جديدة — حصري للـ SuperAdmin (محمي بالـ Middleware).
     */
    public function store(Request $request)
    {
        $validated = $request->validateWithBag('createTask', [
            'title'           => ['required', 'string', 'max:255'],
            'description'     => ['nullable', 'string'],
            'assignee_target' => ['required', 'string'], // الصيغة: admin:3 أو user:5
            'priority'        => ['required', 'in:urgent,first,second,third'],
        ], [
            'title.required'           => 'اسم المهمة مطلوب.',
            'assignee_target.required' => 'يرجى تحديد الشخص الموجهة له المهمة.',
        ]);

        [$assigneeType, $assigneeId] = $this->parseAssignee($validated['assignee_target']);

        Task::create([
            'title'         => $validated['title'],
            'description'   => $validated['description'] ?? null,
            'assignee_type' => $assigneeType,
            'assignee_id'   => $assigneeId,
            'created_by'    => auth('superAdmin')->id(),
            'priority'      => $validated['priority'],
            'status'        => 'pending',
        ]);

        return back()->with('success', 'تم إنشاء المهمة وإسنادها بنجاح.');
    }

    /**
     * تعديل مهمة — حصري للـ SuperAdmin (محمي بالـ Middleware).
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validateWithBag('editTask', [
            'title'           => ['required', 'string', 'max:255'],
            'description'     => ['nullable', 'string'],
            'assignee_target' => ['required', 'string'],
            'priority'        => ['required', 'in:urgent,first,second,third'],
        ]);

        [$assigneeType, $assigneeId] = $this->parseAssignee($validated['assignee_target']);

        $task->update([
            'title'         => $validated['title'],
            'description'   => $validated['description'] ?? null,
            'assignee_type' => $assigneeType,
            'assignee_id'   => $assigneeId,
            'priority'      => $validated['priority'],
        ]);

        return back()->with('success', 'تم تحديث بيانات المهمة بنجاح.');
    }

    /**
     * حذف مهمة — حصري للـ SuperAdmin (محمي بالـ Middleware).
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return back()->with('success', 'تم حذف المهمة بنجاح.');
    }

    /**
     * تحديث حالة المهمة (معلق / قيد التنفيذ / اكتمل / مرفوض)
     * مع تسجيل التواريخ وحساب مدة التنفيذ تلقائياً وإجبار ملاحظة الرفض.
     */
    public function updateStatus(Request $request, Task $task)
    {
        $actor = $this->resolveCurrentActor();

        // حماية الملكية: غير السوبر أدمن لا يغيّر إلا حالة مهامه فقط
        if ($actor['role'] !== 'superAdmin') {
            $isOwner = $task->assignee_type === get_class($actor['model'])
                && (int) $task->assignee_id === (int) $actor['model']->id;

            abort_unless($isOwner, 403, 'غير مصرح لك بتعديل حالة هذه المهمة.');
        }

        $validated = $request->validate([
            'status'         => ['required', 'in:pending,in_progress,completed,rejected'],
            'rejection_note' => ['required_if:status,rejected', 'nullable', 'string', 'max:2000'],
        ], [
            'rejection_note.required_if' => 'يجب كتابة سبب أو ملاحظة الرفض عند اختيار حالة مرفوض.',
        ]);

        $newStatus = $validated['status'];
        $data      = ['status' => $newStatus];

        if ($newStatus === 'in_progress') {
            // يثبّت وقت البدء تلقائياً عند أول انتقال لقيد التنفيذ
            $data['started_at']       = $task->started_at ?? now();
            $data['completed_at']     = null;
            $data['duration_seconds'] = null;
            $data['rejection_note']   = null;
        } elseif ($newStatus === 'completed') {
            $completedAt = now();
            $startedAt   = $task->started_at ?? $completedAt;

            $data['started_at']       = $startedAt;
            $data['completed_at']     = $completedAt;
            $data['duration_seconds'] = (int) round(max(0, $startedAt->diffInSeconds($completedAt)));
            $data['rejection_note']   = null;
        } elseif ($newStatus === 'rejected') {
            $data['rejection_note']   = trim((string) $validated['rejection_note']);
            $data['completed_at']     = null;
            $data['duration_seconds'] = null;
        } else {
            // pending (معلق)
            $data['started_at']       = null;
            $data['completed_at']     = null;
            $data['duration_seconds'] = null;
            $data['rejection_note']   = null;
        }

        $task->update($data);

        return back()->with('success', 'تم تحديث حالة المهمة بنجاح.');
    }

    /**
     * تحديد الحساب المسجل حالياً والغارد التابع له.
     */
    private function resolveCurrentActor(): array
    {
        if ($user = auth('superAdmin')->user()) {
            return ['role' => 'superAdmin', 'model' => $user];
        }

        if ($user = auth('admin')->user()) {
            return ['role' => 'admin', 'model' => $user];
        }

        if ($user = auth('user')->user()) {
            return ['role' => 'user', 'model' => $user];
        }

        abort(401);
    }

    /**
     * تحويل قيمة القائمة المنسدلة (مثل admin:3 أو user:5) إلى الموديل والـ ID والتحقق من وجودهما.
     */
    private function parseAssignee(string $target): array
    {
        [$type, $id] = array_pad(explode(':', $target, 2), 2, null);

        $modelClass = match ($type) {
            'admin' => Admin::class,
            'user'  => User::class,
            default => null,
        };

        if (! $modelClass || ! ctype_digit((string) $id) || ! $modelClass::whereKey((int) $id)->exists()) {
            throw ValidationException::withMessages([
                'assignee_target' => 'الشخص المحدد غير موجود في النظام.',
            ]);
        }

        return [$modelClass, (int) $id];
    }
}
