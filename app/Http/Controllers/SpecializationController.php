<?php

namespace App\Http\Controllers;

use App\Models\Specialization;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SpecializationController extends Controller
{
    public function index()
    {
        return redirect()->route('settings.index')->with('active_tab', 'specializations');
    }

    public function store(Request $request)
    {
        $table = (new Specialization())->getTable();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique($table, 'name')],
        ], [
            'name.required' => 'يرجى إدخال اسم الاختصاص.',
            'name.unique'   => 'هذا الاختصاص مضاف مسبقاً.',
        ]);

        Specialization::create(['name' => trim($validated['name'])]);

        return back()
            ->with('active_tab', 'specializations')
            ->with('success', 'تمت إضافة الاختصاص بنجاح.');
    }

    public function update(Request $request, Specialization $specialization)
    {
        $table = $specialization->getTable();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique($table, 'name')->ignore($specialization->id)],
        ], [
            'name.required' => 'يرجى إدخال اسم الاختصاص.',
            'name.unique'   => 'يوجد اختصاص آخر بنفس هذا الاسم.',
        ]);

        $specialization->update(['name' => trim($validated['name'])]);

        return back()
            ->with('active_tab', 'specializations')
            ->with('success', 'تم تحديث الاختصاص بنجاح.');
    }

    public function destroy(Specialization $specialization)
    {
        try {
            $specialization->delete();
        } catch (QueryException $e) {
            return back()
                ->with('active_tab', 'specializations')
                ->with('error', 'لا يمكن حذف هذا الاختصاص لارتباطه بسجلات قائمة.');
        }

        return back()
            ->with('active_tab', 'specializations')
            ->with('success', 'تم حذف الاختصاص بنجاح.');
    }
}
