<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAttachmentRequest;
use App\Models\Attachment;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class AttachmentController extends Controller
{
    public function store(StoreAttachmentRequest $request, Visit $visit): RedirectResponse
    {
        $this->authorize('update', $visit);

        $file = $request->file('file');
        $path = $file->store(
            "attachments/{$visit->doctor_id}/{$visit->patient_id}/{$visit->id}",
            'local'
        );

        $visit->attachments()->create([
            'doctor_id'     => Auth::id(),
            'type'          => $request->type,
            'original_name' => $file->getClientOriginalName(),
            'disk_path'     => $path,
            'mime_type'     => $file->getMimeType(),
            'size_bytes'    => $file->getSize(),
            'caption'       => $request->caption,
        ]);

        return back()->with('success', 'File uploaded successfully.');
    }

    public function show(Attachment $attachment): Response
    {
        $this->authorize('view', $attachment->visit);

        $fullPath = Storage::disk('local')->path($attachment->disk_path);

        if (! file_exists($fullPath)) {
            abort(404, 'File not found.');
        }

        return response()->file($fullPath, [
            'Content-Type'        => $attachment->mime_type ?? 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . addslashes($attachment->original_name) . '"',
        ]);
    }

    public function destroy(Attachment $attachment): RedirectResponse
    {
        $this->authorize('update', $attachment->visit);

        Storage::disk('local')->delete($attachment->disk_path);
        $attachment->delete();

        return back()->with('success', 'File deleted.');
    }
}
