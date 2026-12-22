<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Attachment;
use App\Models\Document;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    /**
     * Upload an image attachment and persist it in the database for ephemeral PaaS runtimes.
     */
    public function store(Request $request, Project $project, Document $document): JsonResponse
    {
        if (! $project->canEdit($request->user())) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk mengunggah gambar pada dokumen ini.',
            ], 403);
        }

        $validated = $request->validate([
            'image' => ['required', 'file', 'mimes:png,jpg,jpeg,gif,webp', 'max:2048'],
        ], [
            'image.required' => 'Pilih file gambar terlebih dahulu.',
            'image.file' => 'File gambar tidak valid.',
            'image.mimes' => 'Format gambar yang didukung: PNG, JPG, JPEG, GIF, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $file = $validated['image'];
        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membaca isi file gambar.',
            ], 422);
        }

        $mimeType = $file->getMimeType() ?: 'image/png';
        $originalName = $file->getClientOriginalName() ?: 'image.png';

        $attachment = Attachment::create([
            'token' => Attachment::generateToken(),
            'document_id' => $document->id,
            'uploader_id' => $request->user()->id,
            'original_name' => mb_substr($originalName, 0, 255),
            'storage_path' => 'db',
            'mime_type' => $mimeType,
            'size_bytes' => strlen($contents),
            'content_base64' => base64_encode($contents),
        ]);

        ActivityLog::record(
            $project->id,
            $request->user()->id,
            'attachment.created',
            $request->user()->name." mengunggah gambar '{$attachment->original_name}' ke dokumen '{$document->title}'"
        );

        $url = $attachment->url();
        $altBase = pathinfo($attachment->original_name, PATHINFO_FILENAME);
        $altText = trim((string) preg_replace('/[\[\]()\r\n]+/', ' ', $altBase));

        if ($altText === '') {
            $altText = 'gambar';
        }

        return response()->json([
            'success' => true,
            'id' => $attachment->id,
            'token' => $attachment->token,
            'url' => $url,
            'original_name' => $attachment->original_name,
            'size_bytes' => $attachment->size_bytes,
            'markdown' => "![{$altText}]({$url})",
            'delete_url' => route('documents.attachments.destroy', [
                'project' => $project->slug,
                'document' => $document->slug,
                'attachment' => $attachment->id,
            ], false),
        ], 201);
    }

    /**
     * Serve an attachment inline with authorization checks matching document visibility.
     */
    public function show(Request $request, string $token): Response
    {
        $attachment = Attachment::with('document.project')
            ->where('token', $token)
            ->firstOrFail();

        $document = $attachment->document;
        $isPublic = false;

        if ($document !== null) {
            $project = $document->project;

            if ($project !== null && $project->isPubliclyAccessible() && $document->isPublished()) {
                $isPublic = true;
            } elseif ($request->user() === null) {
                abort(404);
            } elseif ($project === null || ! $project->canView($request->user())) {
                abort(403, 'Anda tidak memiliki akses untuk melihat gambar ini.');
            }
        } else {
            if ($request->user() === null) {
                abort(404);
            }

            if (! $request->user()->isAdmin() && $attachment->uploader_id !== $request->user()->id) {
                abort(403, 'Anda tidak memiliki akses untuk melihat gambar ini.');
            }
        }

        $binary = null;

        if (! empty($attachment->content_base64)) {
            $decoded = base64_decode($attachment->content_base64, true);

            if ($decoded !== false) {
                $binary = $decoded;
            }
        }

        if ($binary === null && $attachment->storage_path !== 'db') {
            $disk = Storage::disk('public');

            if ($disk->exists($attachment->storage_path)) {
                $binary = $disk->get($attachment->storage_path);
            }
        }

        if ($binary === null) {
            abort(404);
        }

        $cacheControl = $isPublic ? 'public, max-age=86400' : 'private, max-age=86400';

        return response($binary, 200, [
            'Content-Type' => $attachment->mime_type,
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => $cacheControl,
        ]);
    }

    /**
     * Delete an attachment belonging to the specified document.
     */
    public function destroy(Request $request, Project $project, Document $document, Attachment $attachment): JsonResponse
    {
        if (! $project->canEdit($request->user())) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk menghapus gambar pada dokumen ini.',
            ], 403);
        }

        if ($attachment->document_id !== $document->id) {
            abort(404);
        }

        if ($attachment->storage_path !== 'db') {
            $disk = Storage::disk('public');

            if ($disk->exists($attachment->storage_path)) {
                $disk->delete($attachment->storage_path);
            }
        }

        $name = $attachment->original_name;
        $attachment->delete();

        ActivityLog::record(
            $project->id,
            $request->user()->id,
            'attachment.deleted',
            $request->user()->name." menghapus gambar '{$name}' dari dokumen '{$document->title}'"
        );

        return response()->json([
            'success' => true,
            'message' => 'Gambar berhasil dihapus.',
        ]);
    }
}
