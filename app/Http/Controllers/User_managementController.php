<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;

class User_managementController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('ManagementUsers', compact('users'));
    }
    public function block(User $user)
    {
        $user = User::get();
        $user->update(['is_blocked' => !$user->is_blocked]);
        $message = $user->is_blocked ? 'تم حظر المستخدم' : 'تم فك الحظر عن المستخدم';
        return back()->with('success', $message);
    }
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'تم الحذف بنجاح');
    }
}
