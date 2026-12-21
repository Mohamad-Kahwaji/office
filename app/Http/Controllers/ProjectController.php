<?php

namespace App\Http\Controllers;

use App\Models\Directorate;
use App\Models\ProgramDocument;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('directorate')->latest()->get();

        $currentProjects  = $projects->where('is_archived', false)->values();
        $archivedProjects = $projects->where('is_archived', true)->values();
        $documents        = ProgramDocument::latest()->get();
        $directorates     = Directorate::orderBy('name')->get();

        return view('ProjectsProgramsBank', compact(
            'currentProjects',
            'archivedProjects',
            'documents',
            'directorates'
        ));
    }
    public function store(Request $request)
    {
        $validated = $request->validateWithBag('createProject', [
            'title'          => ['required', 'string', 'max:255'],
            'description'    => ['nullable', 'string'],
            'beneficiary'    => ['nullable', 'string', 'max:255'],
            'directorate_id' => ['nullable', 'integer', 'exists:directorates,id'],
            'manager_name'   => ['nullable', 'string', 'max:255'],
            'category'       => ['required', 'in:proposed,future,postponed,completed'],
            'start_date'     => ['nullable', 'date'],
            'end_date'       => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_archived'    => ['nullable', 'boolean'],
        ]);

        $validated['is_archived'] = $request->boolean('is_archived');

        Project::create($validated);

        return redirect()->route('projects.index')
            ->with('success', 'تم إضافة المشروع بنجاح.')
            ->with('active_tab', $validated['is_archived'] ? 'archive' : 'current');
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validateWithBag('updateProject', [
            'title'          => ['required', 'string', 'max:255'],
            'description'    => ['nullable', 'string'],
            'beneficiary'    => ['nullable', 'string', 'max:255'],
            'directorate_id' => ['nullable', 'integer', 'exists:directorates,id'],
            'manager_name'   => ['nullable', 'string', 'max:255'],
            'category'       => ['required', 'in:proposed,future,postponed,completed'],
            'start_date'     => ['nullable', 'date'],
            'end_date'       => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_archived'    => ['nullable', 'boolean'],
        ]);

        $validated['is_archived'] = $request->boolean('is_archived');

        $project->update($validated);

        return redirect()->route('projects.index')
            ->with('success', 'تم تحديث بيانات المشروع بنجاح.')
            ->with('active_tab', $validated['is_archived'] ? 'archive' : 'current');
    }
}
