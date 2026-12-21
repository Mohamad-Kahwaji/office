<?php

namespace App\Http\Controllers;

use App\Models\superAdmin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SuperAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('ExecutiveDashboard');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     */
    public function show(superAdmin $superAdmin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(superAdmin $superAdmin)
    {
        return view('super_admins.edit', compact('superAdmin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, superAdmin $superAdmin)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('super_admins')->ignore($superAdmin->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $superAdmin->update($validated);
        return redirect()->route('')->with('success', 'تم التعديل بنجاح.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(superAdmin $superAdmin)
    {
        //
    }

    public function user_management()
    {
        $users = User::get()->all();
        return view('', compact('users'));
    }


    public function new_users()
    {
        $users = User::latest()->get('status' == 'pending');
        return redirect()->route('', compact('users'));
    }
}
