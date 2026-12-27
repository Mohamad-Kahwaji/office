<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionController extends Controller
{
    public function index()
    {
        $adminRoles = Role::where('guard_name', 'admin')->with('permissions')->orderBy('name')->get();
        $userRoles  = Role::where('guard_name', 'user')->with('permissions')->orderBy('name')->get();

        $adminPermissions = Permission::where('guard_name', 'admin')->orderBy('name')->get();
        $userPermissions  = Permission::where('guard_name', 'user')->orderBy('name')->get();

        $admins = Admin::with('roles')->latest()->get();
        $users  = User::where('status', 'accept')->with('roles')->latest()->get();

        return view('RolesPermissions', compact(
            'adminRoles',
            'userRoles',
            'adminPermissions',
            'userPermissions',
            'admins',
            'users'
        ));
    }

    public function store(Request $request)
    {
        $guard = $request->input('guard_name');

        $validated = $request->validateWithBag('createRole', [
            'guard_name'    => ['required', Rule::in(['admin', 'user'])],
            'name'          => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')->where('guard_name', $guard),
            ],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => [
                'string',
                Rule::exists('permissions', 'name')->where('guard_name', $guard),
            ],
        ]);

        $role = Role::create([
            'name'       => $validated['name'],
            'guard_name' => $validated['guard_name'],
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return back()->with('success', "تم إنشاء الدور «{$role->name}» بنجاح.");
    }

    public function update(Request $request, Role $role)
    {
        abort_unless(in_array($role->guard_name, ['admin', 'user'], true), 403);

        $validated = $request->validateWithBag('editRole', [
            'name'          => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')
                    ->where('guard_name', $role->guard_name)
                    ->ignore($role->id),
            ],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => [
                'string',
                Rule::exists('permissions', 'name')->where('guard_name', $role->guard_name),
            ],
        ]);

        $role->update(['name' => $validated['name']]);
        $role->syncPermissions($validated['permissions'] ?? []);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return back()->with('success', "تم تحديث صلاحيات الدور «{$role->name}».");
    }

    public function destroy(Role $role)
    {
        abort_unless(in_array($role->guard_name, ['admin', 'user'], true), 403);

        $name = $role->name;
        $role->delete();
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return back()->with('success', "تم حذف الدور «{$name}» بنجاح.");
    }

    public function assignAdmin(Request $request, Admin $admin)
    {
        $validated = $request->validate([
            'role' => [
                'nullable',
                'string',
                Rule::exists('roles', 'name')->where('guard_name', 'admin'),
            ],
        ]);

        $role = ! empty($validated['role'])
            ? Role::findByName($validated['role'], 'admin')
            : null;

        $admin->syncRoles($role ? [$role] : []);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return back()->with('success', "تم تحديث دور المشرف «{$admin->name}».");
    }

    public function assignUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => [
                'nullable',
                'string',
                Rule::exists('roles', 'name')->where('guard_name', 'user'),
            ],
        ]);

        $role = ! empty($validated['role'])
            ? Role::findByName($validated['role'], 'user')
            : null;

        $user->syncRoles($role ? [$role] : []);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return back()->with('success', "تم تحديث دور المستخدم «{$user->name}».");
    }
}
