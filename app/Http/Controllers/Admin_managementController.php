<?php

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\User;

class Admin_managementController extends Controller
{
    public function index()
    {
        $users = Admin::latest()->get();
        return view('', compact('users'));
    }
    public function block(User $user)
    {
        $user = User::get();
        $user->update(['is_blocked' => ! $user->is_blocked]);
        $message = $user->is_blocked ?  'تم حظر الأدمن' : 'تم فك الحظر عن الأدمن';
        return back()->with('success', $message);
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('')->with('success', 'تم الحذف بنجاح');
    }
}
