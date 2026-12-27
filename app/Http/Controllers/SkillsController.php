<?php

namespace App\Http\Controllers;

use App\Models\Skills;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SkillsController extends Controller
{
    public function index()
    {
        return redirect()->route('settings.index')->with('active_tab', 'skills');
    }

    public function store(Request $request)
    {
        $table = (new Skills())->getTable();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique($table, 'name')],
        ], [
            'name.required' => 'يرجى إدخال اسم المهارة.',
            'name.unique'   => 'هذه المهارة مضافة مسبقاً.',
        ]);

        Skills::create(['name' => trim($validated['name'])]);

        return back()
            ->with('active_tab', 'skills')
            ->with('success', 'تمت إضافة المهارة بنجاح.');
    }

    public function update(Request $request, Skills $skill)
    {
        $table = $skill->getTable();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique($table, 'name')->ignore($skill->id)],
        ], [
            'name.required' => 'يرجى إدخال اسم المهارة.',
            'name.unique'   => 'توجد مهارة أخرى بنفس هذا الاسم.',
        ]);

        $skill->update(['name' => trim($validated['name'])]);

        return back()
            ->with('active_tab', 'skills')
            ->with('success', 'تم تحديث المهارة بنجاح.');
    }

    public function destroy(Skills $skill)
    {
        try {
            $skill->delete();
        } catch (QueryException $e) {
            return back()
                ->with('active_tab', 'skills')
                ->with('error', 'لا يمكن حذف هذه المهارة لارتباطها بسجلات قائمة.');
        }

        return back()
            ->with('active_tab', 'skills')
            ->with('success', 'تم حذف المهارة بنجاح.');
    }
}
