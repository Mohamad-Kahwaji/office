<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Admin_managementController extends Controller
{
    public function index()
    {
        $admins = Admin::latest()->get();

        return view('ManagementAdmins', compact('admins'));
    }

    public function store(Request $request)
    {
        $validated = $request->validateWithBag('createAdmin', [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:admins,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'      => 'اسم المشرف مطلوب.',
            'email.required'     => 'البريد الإلكتروني مطلوب.',
            'email.email'        => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.unique'       => 'هذا البريد الإلكتروني مستخدم لمشرف آخر مسبقاً.',
            'password.required'  => 'كلمة المرور مطلوبة.',
            'password.min'       => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
        ]);

        Admin::create([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
            'is_blocked' => false,
        ]);

        return redirect()
            ->route('admins.index')
            ->with('success', 'تم إنشاء حساب المشرف بنجاح.');
    }

    public function block(Admin $admin)
    {
        if (auth('admin')->check() && auth('admin')->id() === $admin->id) {
            return back()->with('error', 'لا يمكنك حظر حسابك الشخصي.');
        }

        $admin->update(['is_blocked' => ! $admin->is_blocked]);

        $message = $admin->is_blocked
            ? 'تم حظر الأدمن بنجاح.'
            : 'تم فك الحظر عن الأدمن بنجاح.';

        return back()->with('success', $message);
    }

    public function destroy(Admin $admin)
    {
        if (auth('admin')->check() && auth('admin')->id() === $admin->id) {
            return back()->with('error', 'لا يمكنك حذف حسابك الشخصي.');
        }

        $admin->delete();

        return redirect()
            ->route('admins.index')
            ->with('success', 'تم حذف المشرف بنجاح.');
    }
}
