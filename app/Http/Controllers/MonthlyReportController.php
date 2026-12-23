<?php

namespace App\Http\Controllers;

use App\Models\MonthlyReport;
use Illuminate\Http\Request;
use App\Services\MonthlyReportExcelExporter;

class MonthlyReportController extends Controller
{
    public function index()
    {
        $reports = MonthlyReport::withCount(['events', 'challenges', 'priorities'])
            ->latest()
            ->paginate(12);

        return view('WorkReports', compact('reports'));
    }

    public function store(Request $request)
    {
        $validated = $request->validateWithBag('createReport', [
            'department_name' => ['required', 'string', 'max:255'],
            'report_period'   => ['required', 'string', 'max:100'],
            'prepared_by'     => ['nullable', 'string', 'max:255'],
            'submitted_to'    => ['nullable', 'string', 'max:255'],
            'director_name'   => ['nullable', 'string', 'max:255'],
        ]);

        $authUser = auth('superAdmin')->user()
            ?? auth('admin')->user();

        $validated['prepared_by']     = $validated['prepared_by'] ?: ($authUser?->name ?? 'غير محدد');
        $validated['generation_type'] = 'manual';
        $validated['status']          = 'draft';

        $report = MonthlyReport::create($validated);

        return redirect()->route('reports.show', $report)
            ->with('success', 'تم إنشاء مسودة التقرير الشهري بنجاح.');
    }

    public function show(MonthlyReport $report)
    {
        $report->load(['events', 'challenges', 'priorities']);

        $activities = $report->events->where('type', 'activity')->values();
        $meetings   = $report->events->where('type', 'meeting')->values();

        return view('WorkReportShow', compact('report', 'activities', 'meetings'));
    }

    public function update(Request $request, MonthlyReport $report)
    {
        $validated = $request->validate([
            'department_name'  => ['required', 'string', 'max:255'],
            'report_period'    => ['required', 'string', 'max:100'],
            'prepared_by'      => ['nullable', 'string', 'max:255'],
            'submitted_to'     => ['nullable', 'string', 'max:255'],
            'overall_progress' => ['nullable', 'string'],
            'director_name'    => ['nullable', 'string', 'max:255'],
        ]);

        $report->update($validated);

        return back()->with('success', 'تم تحديث بيانات التقرير بنجاح.');
    }

    public function toggleStatus(MonthlyReport $report)
    {
        $newStatus = $report->status === 'approved' ? 'draft' : 'approved';
        $report->update(['status' => $newStatus]);

        $message = $newStatus === 'approved'
            ? 'تم اعتماد التقرير النهائي بنجاح.'
            : 'تمت إعادة التقرير إلى حالة المسودة.';

        return back()->with('success', $message);
    }

    public function destroy(MonthlyReport $report)
    {
        $report->delete();

        return redirect()->route('reports.index')
            ->with('success', 'تم حذف التقرير بنجاح.');
    }
    public function exportExcel(MonthlyReport $report, MonthlyReportExcelExporter $exporter)
    {
        return $exporter->download($report);
    }
}
