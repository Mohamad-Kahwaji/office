<?php

namespace App\Http\Controllers;

use App\Models\Directorate;
use App\Models\Qualification;
use App\Models\Skills;
use App\Models\Specialization;
use App\Models\Talent;
use Illuminate\Http\Request;

class TalentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $talents = Talent::with(['qualification', 'specialization', 'skill', 'directorate'])
        ->latest()
        ->get();

    return view('TalentBank', compact('talents'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'qualification_id' => ['required', 'integer', 'exists:qualifications,id'],
            'specialization_id' => ['required', 'integer', 'exists:specializations,id'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:60'],
            'skills_id' => ['nullable', 'integer', 'exists:skills,id'],
            'directorate_id' => ['nullable', 'integer', 'exists:directorates,id'],
            'status' => ['nullable', 'in:new,reject,accept,under_review'],
        ]);
        $validate['status'] ??= 'new';
        Talent::create($validate);

        return redirect()->route('talent.index')->with('success', 'تم إضافة المرشح بنجاح.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function create()
    {
        $qualifications  = Qualification::all();
        $specializations = Specialization::all();
        $skills          = Skills::all();
        $directorates    = Directorate::all();

        return view('TalentCreate', compact(
            'qualifications',
            'specializations',
            'skills',
            'directorates'
        ));
    }

    public function updateStatus(Request $request, Talent $talent)
{
    $validated = $request->validate([
        'status' => ['required', 'in:new,under_review,accept,reject'],
    ]);

    $talent->update(['status' => $validated['status']]);

    return response()->json([
        'success' => true,
        'status'  => $talent->status,
    ]);
}

    /**
     * Display the specified resource.
     */
    public function show(Talent $talent)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Talent $talent)
{
    $qualifications  = Qualification::all();
    $specializations = Specialization::all();
    $skills          = Skill::all();
    $directorates    = Directorate::all();

    return view('update_talent', compact(
        'talent',
        'qualifications',
        'specializations',
        'skills',
        'directorates'
    ));
}

/**
 * Update the specified resource in storage.
 */
public function update(Request $request, Talent $talent)
{
    $validate = $request->validate([
        'full_name'         => ['required', 'string', 'max:255'],
        'qualification_id'  => ['required', 'integer', 'exists:qualifications,id'],
        'specialization_id' => ['required', 'integer', 'exists:specializations,id'],
        'experience_years'  => ['required', 'integer', 'min:0', 'max:60'],
        'skills_id'         => ['nullable', 'integer', 'exists:skills,id'],
        'directorate_id'    => ['nullable', 'integer', 'exists:directorates,id'],
        'status'            => ['nullable', 'in:new,reject,accept,under_review'],
    ]);

    $validate['status'] ??= $talent->status ?? 'new';

    $talent->update($validate);

    return redirect()->route('talent.index')->with('success', 'تم تحديث المرشح بنجاح.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Talent $talent)
    {
        //
    }
}
