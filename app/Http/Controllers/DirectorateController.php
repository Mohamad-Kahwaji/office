<?php

namespace App\Http\Controllers;

use App\Models\Directorate;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DirectorateController extends Controller
{
    public function index()
    {
        return redirect()->route('settings.index')->with('active_tab', 'directorates');
    }

    public function store(Request $request)
    {
        $table = (new Directorate())->getTable();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique($table, 'name')],
        ], [
            'name.required' => 'يرجى إدخال اسم المديرية.',
            'name.unique'   => 'هذه المديرية مضافة مسبقاً.',
        ]);

        Directorate::create(['name' => trim($validated['name'])]);

        return back()
            ->with('active_tab', 'directorates')
            ->with('success', 'تمت إضافة المديرية بنجاح.');
    }

    public function update(Request $request, Directorate $directorate)
    {
        $table = $directorate->getTable();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique($table, 'name')->ignore($directorate->id)],
        ], [
            'name.required' => 'يرجى إدخال اسم المديرية.',
            'name.unique'   => 'يوجد مديرية أخرى بنفس هذا الاسم.',
        ]);

        $directorate->update(['name' => trim($validated['name'])]);

        return back()
            ->with('active_tab', 'directorates')
            ->with('success', 'تم تحديث بيانات المديرية بنجاح.');
    }

    public function destroy(Directorate $directorate)
    {
        try {
            $directorate->delete();
        } catch (QueryException $e) {
            return back()
                ->with('active_tab', 'directorates')
                ->with('error', 'لا يمكن حذف هذه المديرية لارتباطها بسجلات أو مشاريع قائمة.');
        }

        return back()
            ->with('active_tab', 'directorates')
            ->with('success', 'تم حذف المديرية بنجاح.');
    }
}
