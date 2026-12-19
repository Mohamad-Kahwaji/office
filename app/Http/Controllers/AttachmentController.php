<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use Illuminate\Http\Request;

class AttachmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['string', 'required', 'max:255'],
            'details' => ['string', 'nullable'],
            'drive_url' => ['required', 'url', 'max:500']
        ]);
        Attachment::create($validated);
        return redirect()->route('attachments.index')->with('success', 'تم إضافة المرفق بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Attachment $attachment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Attachment $attachment)
    {
        return view('');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Attachment $attachment)
    {
        $validated = $request->validate([
            'name' => ['string', 'required', 'max:255'],
            'details' => ['string', 'nullable'],
            'drive_url' => ['required', 'url', 'max:500']
        ]);
        $request->update($validated);
        return redirect()->route('');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Attachment $attachment)
    {
        $attachment->delete();
        return back()->with('success', 'تم حذف المرفق بنجاح.');
    }
}
