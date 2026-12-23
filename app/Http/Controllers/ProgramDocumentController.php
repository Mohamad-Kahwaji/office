<?php

namespace App\Http\Controllers;

use App\Models\ProgramDocument;
use Illuminate\Http\Request;

class ProgramDocumentController extends Controller
{

    public function index()
    {
        $programs = ProgramDocument::latest()->get();
        return view('', compact('programs'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'     => ['required', 'string', 'max:255'],
            'file_path' => ['required', 'url', 'max:500'],
            'category'  => ['required', 'in:guidelines,training_programs,regulations_charters'],
        ]);

        ProgramDocument::create($validated);

        return back()->with('success', 'تم إضافة ملف البرنامج بنجاح.');
    }

    public function update(Request $request, ProgramDocument $programDocument)
    {
        $validated = $request->validate([
            'title'     => ['required', 'string', 'max:255'],
            'file_path' => ['required', 'url', 'max:500'],
            'category'  => ['required', 'in:guidelines,training_programs,regulations_charters'],
        ]);

        $programDocument->update($validated);

        return back()->with('success', 'تم تحديث ملف البرنامج بنجاح.');
    }

    public function destroy(ProgramDocument $programDocument)
    {
        $programDocument->delete();

        return redirect()->route('projects.index')
            ->with('success', 'تم حذف ملف البرنامج بنجاح.')
            ->with('active_tab', 'programs');
    }
}
