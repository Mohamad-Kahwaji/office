<?php

namespace App\Http\Controllers;

use App\Models\MonthlyReport;
use App\Models\ReportChallenge;
use App\Models\ReportEvent;
use App\Models\ReportPriority;
use Illuminate\Http\Request;

class ReportItemController extends Controller
{
    public function storeEvent(Request $request, MonthlyReport $report)
    {
        $validated = $request->validate([
            'type'            => ['required', 'in:activity,meeting'],
            'title'           => ['required', 'string', 'max:255'],
            'event_date'      => ['nullable', 'date'],
            'target_audience' => ['nullable', 'string', 'max:255'],
            'expected_output' => ['nullable', 'string', 'max:255'],
            'location'        => ['nullable', 'string', 'max:255'],
            'attendees_count' => ['nullable', 'integer', 'min:0'],
            'notes'           => ['nullable', 'string'],
        ]);

        $report->events()->create($validated);

        $tab = $validated['type'] === 'activity' ? 'activities' : 'meetings';

        return back()
            ->with('success', 'تمت الإضافة بنجاح.')
            ->with('active_section', $tab);
    }

    public function destroyEvent(ReportEvent $event)
    {
        $tab = $event->type === 'activity' ? 'activities' : 'meetings';
        $event->delete();

        return back()
            ->with('success', 'تم الحذف بنجاح.')
            ->with('active_section', $tab);
    }

    // --- القسم 3: التحديات والمعوقات ---
    public function storeChallenge(Request $request, MonthlyReport $report)
    {
        $validated = $request->validate([
            'challenge'          => ['required', 'string', 'max:255'],
            'category'           => ['nullable', 'string', 'max:255'],
            'impact_level'       => ['required', 'in:high,medium,low'],
            'causes'             => ['nullable', 'string'],
            'expected_impact'    => ['nullable', 'string'],
            'responsible_entity' => ['nullable', 'string', 'max:255'],
            'current_status'     => ['nullable', 'string', 'max:255'],
            'proposed_solutions' => ['nullable', 'string'],
        ]);

        $report->challenges()->create($validated);

        return back()
            ->with('success', 'تم إضافة التحدي بنجاح.')
            ->with('active_section', 'challenges');
    }

    public function destroyChallenge(ReportChallenge $challenge)
    {
        $challenge->delete();

        return back()
            ->with('success', 'تم حذف التحدي بنجاح.')
            ->with('active_section', 'challenges');
    }

    // --- القسم 4: أولويات الشهر التالي ---
    public function storePriority(Request $request, MonthlyReport $report)
    {
        $validated = $request->validate([
            'title'               => ['required', 'string', 'max:255'],
            'priority'            => ['required', 'in:urgent,important,medium'],
            'start_date'          => ['nullable', 'date'],
            'end_date'            => ['nullable', 'date', 'after_or_equal:start_date'],
            'assignee'            => ['nullable', 'string', 'max:255'],
            'expected_output'     => ['nullable', 'string', 'max:255'],
            'progress'            => ['nullable', 'integer', 'min:0', 'max:100'],
            'supporting_entities' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['progress'] = $validated['progress'] ?? 0;

        $report->priorities()->create($validated);

        return back()
            ->with('success', 'تم إضافة الأولوية بنجاح.')
            ->with('active_section', 'priorities');
    }

    public function destroyPriority(ReportPriority $priority)
    {
        $priority->delete();

        return back()
            ->with('success', 'تم حذف الأولوية بنجاح.')
            ->with('active_section', 'priorities');
    }
}
