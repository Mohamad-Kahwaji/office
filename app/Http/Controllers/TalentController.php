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
    public function index(Request $request)
    {
        $query = Talent::with(['qualification', 'specialization', 'skill', 'directorate']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('directorate_id')) {
            $query->where('directorate_id', $request->integer('directorate_id'));
        }

        if ($request->filled('q')) {
            $q = trim((string) $request->input('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('full_name', 'like', "%{$q}%")
                    ->orWhereHas('qualification', fn($r) => $r->where('name', 'like', "%{$q}%"))
                    ->orWhereHas('specialization', fn($r) => $r->where('name', 'like', "%{$q}%"))
                    ->orWhereHas('skill', fn($r) => $r->where('name', 'like', "%{$q}%"))
                    ->orWhereHas('directorate', fn($r) => $r->where('name', 'like', "%{$q}%"));
            });
        }

        $talents = $query->latest()->get();
        $directorates = Directorate::orderBy('name')->get();

        $counts = [
            'total'        => Talent::count(),
            'new'          => Talent::where('status', 'new')->count(),
            'under_review' => Talent::where('status', 'under_review')->count(),
            'accept'       => Talent::where('status', 'accept')->count(),
        ];

        return view('TalentBank', compact('talents', 'directorates', 'counts'));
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
        $skills          = Skills::all();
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
    public function getDownloadUrlAttribute(): ?string
    {
        $url = (string) ($this->cv_url ?? $this->drive_url ?? '');

        if ($url === '') {
            return null;
        }

        // 1. ملفات Google Docs / Sheets / Slides
        if (preg_match('#docs\.google\.com/(document|spreadsheets|presentation)/d/([a-zA-Z0-9_-]+)#', $url, $matches)) {
            $type   = $matches[1];
            $id     = $matches[2];
            $format = match ($type) {
                'document'     => 'docx',
                'spreadsheets' => 'xlsx',
                'presentation' => 'pptx',
            };

            return "https://docs.google.com/{$type}/d/{$id}/export?format={$format}";
        }

        // 2. روابط ملفات Drive العادية (/file/d/{id})
        if (preg_match('#drive\.google\.com/file/d/([a-zA-Z0-9_-]+)#', $url, $matches)) {
            return "https://drive.google.com/uc?export=download&id={$matches[1]}";
        }

        // 3. روابط ملفات Drive بصيغة (?id={id})
        if (preg_match('#drive\.google\.com/(?:open|uc)\?.*id=([a-zA-Z0-9_-]+)#', $url, $matches)) {
            return "https://drive.google.com/uc?export=download&id={$matches[1]}";
        }

        // 4. مجلد أو رابط خارجي: يرجّعه كما هو
        return $url;
    }
}
