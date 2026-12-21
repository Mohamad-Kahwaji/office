<?php

namespace App\Http\Controllers;

use App\Models\User;

class StatususerController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();

        return view('users.status', compact('users'));
    }

    public function accept(User $user)
    {
        $user->update(['status' => 'accept']);

        return back()->with('success', 'تم قَبول المستخدم الجديد وتفعيل دخوله للمنصة.');
    }

    public function rejected(User $user)
    {
        $user->update(['status' => 'rejected']);

        return back()->with('success', 'تم رفض طلب المستخدم الجديد.');
    }

    public function pending(User $user)
    {
        $user->update(['status' => 'pending']);

        return back()->with('success', 'تم تعليق حساب المستخدم وإعادته لقائمة الانتظار.');
    }
}
