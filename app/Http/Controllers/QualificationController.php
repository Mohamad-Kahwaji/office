<?php

namespace App\Http\Controllers;

use App\Models\Qualification;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QualificationController extends Controller
{
    public function index()
    {
        return redirect()->route('settings.index')->with('active_tab', 'qualifications');
    }

    public function store(Request $request)
    {
        $table = (new Qualification())->getTable();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique($table, 'name')],
        ], [
            'name.required' => 'يرجى إدخال اسم المؤهل العلمي.',
            'name.unique'   => 'هذا المؤهل العلمي مضاف مسبقاً.',
        ]);

        Qualification::create(['name' => trim($validated['name'])]);

        return back()
            ->with('active_tab', 'qualifications')
            ->with('success', 'تمت إضافة المؤهل العلمي بنجاح.');
    }

    public function update(Request $request, Qualification $qualification)
    {
        $table = $qualification->getTable();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique($table, 'name')->ignore($qualification->id)],
        ], [
            'name.required' => 'يرجى إدخال اسم المؤهل العلمي.',
            'name.unique'   => 'يوجد مؤهل علمي آخر بنفس هذا الاسم.',
        ]);

        $qualification->update(['name' => trim($validated['name'])]);

        return back()
            ->with('active_tab', 'qualifications')
            ->with('success', 'تم تحديث المؤهل العلمي بنجاح.');
    }

    public function destroy(Qualification $qualification)
    {
        try {
            $qualification->delete();
        } catch (QueryException $e) {
            return back()
                ->with('active_tab', 'qualifications')
                ->with('error', 'لا يمكن حذف هذا المؤهل العلمي لارتباطه بكفاءات مسجلة.');
        }

        return back()
            ->with('active_tab', 'qualifications')
            ->with('success', 'تم حذف المؤهل العلمي بنجاح.');
    }
}
