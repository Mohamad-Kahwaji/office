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
        $attachments = Attachment::latest()->get();

        return view('attachments', compact('attachments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}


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
        return redirect()->route('attachments.index')->with('success', 'تم حفظ التعديلات بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Attachment $attachment)
    {
        $attachment->delete();
        return redirect()->route('attachments.index')->with('success', 'تم حذف الملف بنجاح.');
    }


    public function getDownloadUrlAttribute(): string
    {
        $url = (string) $this->drive_url;

        // 1. ملفات Google Docs / Sheets / Slides
        if (preg_match('#docs\.google\.com/(document|spreadsheets|presentation)/d/([a-zA-Z0-9_-]+)#', $url, $matches)) {
            $type   = $matches[1];
            $id     = $matches[2];
            $format = match ($type) {
                'document'     => 'docx',
                'spreadsheets' => 'xlsx',
                'presentation' => 'pptx',
            };

            return "https://docs.google.com/{$type}/d/{$id}/export?format={$format}";
        }

        // 2. روابط ملفات Drive العادية (/file/d/{id})
        if (preg_match('#drive\.google\.com/file/d/([a-zA-Z0-9_-]+)#', $url, $matches)) {
            return "https://drive.google.com/uc?export=download&id={$matches[1]}";
        }

        // 3. روابط ملفات Drive بصيغة (?id={id})
        if (preg_match('#drive\.google\.com/(?:open|uc)\?.*id=([a-zA-Z0-9_-]+)#', $url, $matches)) {
            return "https://drive.google.com/uc?export=download&id={$matches[1]}";
        }

        // 4. مجلد أو رابط خارجي: يرجّعه كما هو
        return $url;
    }
}
