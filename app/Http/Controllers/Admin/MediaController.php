<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use App\Models\MediaFolder;
use App\Services\AuditLogService;
use App\Services\MediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(Request $request, MediaService $mediaService): View|JsonResponse
    {
        $query = MediaFile::with('folder')->latest();

        if ($request->filled('folder_id')) {
            $query->where('folder_id', $request->integer('folder_id'));
        }
        if ($request->filled('type')) {
            $query->where('file_type', $request->string('type'));
        }
        if ($request->filled('q')) {
            $q = '%'.$request->string('q').'%';
            $query->where(fn ($s) => $s->where('original_name', 'like', $q)->orWhere('alt_text', 'like', $q)->orWhere('title', 'like', $q));
        }

        $files = $query->paginate(24)->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'items' => $files->getCollection()->map(fn (MediaFile $f) => [
                    'id' => $f->id,
                    'url' => $f->url(),
                    'webp_url' => $f->webpUrl(),
                    'name' => $f->original_name,
                    'alt_text' => $f->alt_text,
                    'size' => $f->humanSize(),
                    'dimensions' => $f->width ? "{$f->width}×{$f->height}" : null,
                ]),
            ]);
        }

        $folders = MediaFolder::withCount('files')->orderBy('name')->get();
        $usageMap = [];
        foreach ($files as $f) {
            $usageMap[$f->id] = $mediaService->usageCount($f);
        }

        return view('admin.media.index', compact('files', 'folders', 'usageMap'));
    }

    public function store(Request $request, MediaService $mediaService): RedirectResponse|JsonResponse
    {
        if ($request->hasFile('files')) {
            foreach ((array) $request->file('files') as $rawFile) {
                if ($rawFile && ! $rawFile->isValid()) {
                    return back()->with('error', 'One or more files could not be uploaded because they exceed PHP upload_max_filesize ('.ini_get('upload_max_filesize').'). Maximum recommended per file: 20 MB.');
                }
            }
        }

        $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,avif,gif,svg,mp4,webm,pdf', 'max:25600'],
            'folder_id' => ['nullable', 'integer', 'exists:media_folders,id'],
            'alt_text' => ['nullable', 'string', 'max:200'],
        ]);

        $uploaded = [];
        foreach ($request->file('files') as $file) {
            $uploaded[] = $mediaService->upload(
                $file,
                $request->integer('folder_id') ?: null,
                $request->input('alt_text')
            );
        }

        AuditLogService::log('media.uploaded', 'media', 'Uploaded '.count($uploaded).' media asset(s)');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Uploaded '.count($uploaded).' file(s).',
                'files' => collect($uploaded)->map(fn (MediaFile $f) => ['id' => $f->id, 'url' => $f->url(), 'alt_text' => $f->alt_text]),
            ]);
        }

        return back()->with('success', count($uploaded).' asset(s) uploaded, optimized, and indexed.');
    }

    public function storeFolder(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'parent_id' => ['nullable', 'integer', 'exists:media_folders,id'],
        ]);

        $slug = Str::slug($data['name']);
        if (MediaFolder::where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        MediaFolder::create([
            'name' => $data['name'],
            'slug' => $slug,
            'parent_id' => $data['parent_id'] ?? null,
        ]);

        return back()->with('success', "Folder '{$data['name']}' created.");
    }

    public function update(Request $request, MediaFile $mediaFile): RedirectResponse
    {
        $data = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:500'],
            'folder_id' => ['nullable', 'integer', 'exists:media_folders,id'],
        ]);

        $mediaFile->update($data);

        return back()->with('success', 'Media metadata updated.');
    }

    public function destroy(Request $request, MediaFile $mediaFile, MediaService $mediaService): RedirectResponse
    {
        $force = $request->boolean('force');
        $deleted = $mediaService->delete($mediaFile, $force);

        if (! $deleted) {
            return back()->with('error', 'Asset is actively referenced by products or pages. Detach it first or confirm force deletion.');
        }

        AuditLogService::log('media.deleted', 'media', "Deleted media file {$mediaFile->original_name}");

        return back()->with('success', 'Media asset permanently removed.');
    }
}
