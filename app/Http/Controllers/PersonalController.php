<?php

namespace App\Http\Controllers;

use App\Models\superAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PersonalController extends Controller
{
    public function update(Request $request)
    {

        $user = Auth::guard('superAdmin')->user()
            ?? Auth::guard('admin')->user()
            ?? Auth::guard('user')->user();

        abort_unless($user, 403);


        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => [
                'required',
                'email',
                'max:255',
                Rule::unique($user->getTable(), 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (filled($validated['password'] ?? null)) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return back()->with('success', 'تم تحديث الملف الشخصي بنجاح.');
    }
    public function edit()
    {
        $user = Auth::guard('superAdmin')->user()
            ?? Auth::guard('admin')->user()
            ?? Auth::guard('user')->user();

        abort_unless($user, 403);

        return view('Profile', compact('user'));
    }

    public function index()
    {
        return view('');
    }
}
