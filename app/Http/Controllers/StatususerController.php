<?php

namespace App\Http\Controllers;

use App\Models\User;

class StatususerController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();

        return view('ManagementUsers', compact('users'));
    }

    public function accept(User $user)
    {
        $user->forceFill(['status' => 'accept'])->save();

        return back()->with('success', 'تم قَبول المستخدم الجديد وتفعيل دخوله للمنصة.');
    }

    public function rejected(User $user)
    {
        $user->forceFill(['status' => 'rejected'])->save();

        return back()->with('success', 'تم رفض طلب المستخدم الجديد.');
    }

    public function pending(User $user)
    {
        $user->forceFill(['status' => 'pending'])->save();

        return back()->with('success', 'تم تعليق حساب المستخدم وإعادته لقائمة الانتظار.');
    }
}
