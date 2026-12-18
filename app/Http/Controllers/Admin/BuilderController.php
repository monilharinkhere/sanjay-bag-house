<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BuilderRevision;
use App\Models\Category;
use App\Models\Collection;
use App\Models\PageSection;
use App\Models\SectionTemplate;
use App\Services\AuditLogService;
use App\Services\BuilderService;
use App\Services\MediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuilderController extends Controller
{
    public function index(Request $request, BuilderService $builder): View
    {
        $pageKey = (string) $request->query('page', 'home');
        if ($pageKey === 'home') {
            $builder->seedDefaultHomeLayout();
        }

        $sections = PageSection::where('page_key', $pageKey)->orderBy('sort_order')->get();
        $revisions = BuilderRevision::where('page_key', $pageKey)->orderByDesc('id')->limit(15)->get();
        $templates = SectionTemplate::where('section_type', 'page_layout')->latest()->get();

        return view('admin.builder.index', [
            'pageKey' => $pageKey,
            'sections' => $sections,
            'catalog' => $builder->sectionCatalog(),
            'revisions' => $revisions,
            'templates' => $templates,
            'categories' => Category::orderBy('name')->get(),
            'collections' => Collection::orderBy('name')->get(),
        ]);
    }

    public function addSection(Request $request, BuilderService $builder): RedirectResponse
    {
        $data = $request->validate([
            'page_key' => ['required', 'string', 'max:80'],
            'section_type' => ['required', 'string', 'max:80'],
        ]);

        $catalog = $builder->sectionCatalog();
        abort_unless(isset($catalog[$data['section_type']]), 422, 'Unknown section type.');

        $def = $catalog[$data['section_type']];
        $firstVariant = array_key_first($def['variants']) ?: 'default';
        $nextOrder = ((int) PageSection::where('page_key', $data['page_key'])->max('sort_order')) + 1;
        $design = $builder->defaultDesign();

        $sec = PageSection::create([
            'page_key' => $data['page_key'],
            'section_type' => $data['section_type'],
            'layout_variant' => $firstVariant,
            'title' => $def['label'],
            'sort_order' => $nextOrder,
            'is_enabled' => true,
            'status' => 'draft',
            'content' => $def['defaults'],
            'design' => $design,
            'published_snapshot' => [
                'layout_variant' => $firstVariant,
                'content' => $def['defaults'],
                'design' => $design,
            ],
        ]);

        AuditLogService::log('builder.section_added', 'builder', "Added section {$def['label']} to {$data['page_key']}", $sec);

        return redirect()->route('admin.builder.index', ['page' => $data['page_key'], 'active_section' => $sec->id])
            ->with('success', "Added '{$def['label']}' section to draft.");
    }

    public function updateSection(Request $request, PageSection $section, BuilderService $builder, MediaService $mediaService): RedirectResponse
    {
        $incomingContent = $request->input('content', []);
        $existingContent = $section->content ?? [];

        if ($request->hasFile('image_file') && $request->file('image_file')->isValid()) {
            $incomingContent['image_url'] = $mediaService->upload($request->file('image_file'), null, $section->title)->url();
        }
        if ($request->hasFile('video_file') && $request->file('video_file')->isValid()) {
            $incomingContent['video_url'] = $mediaService->upload($request->file('video_file'), null, $section->title.' Video')->url();
        }

        if ($request->filled('items_json')) {
            $decoded = json_decode((string) $request->input('items_json'), true);
            if (is_array($decoded)) {
                if (isset($existingContent['slides'])) {
                    $incomingContent['slides'] = $decoded;
                } elseif (isset($existingContent['tiles'])) {
                    $incomingContent['tiles'] = $decoded;
                } elseif (isset($existingContent['clients'])) {
                    $incomingContent['clients'] = $decoded;
                } else {
                    $incomingContent['items'] = $decoded;
                }
            }
        }

        $mergedContent = array_replace($existingContent, $incomingContent);
        $mergedDesign = array_replace($builder->defaultDesign(), $section->design ?? [], $request->input('style', []), [
            'visible_desktop' => $request->boolean('visible_desktop', true),
            'visible_tablet' => $request->boolean('visible_tablet', true),
            'visible_mobile' => $request->boolean('visible_mobile', true),
        ]);

        // Preserve prior published snapshot if transitioning from published -> draft
        $publishedSnapshot = $section->published_snapshot ?: [
            'layout_variant' => $section->layout_variant,
            'content' => $existingContent,
            'design' => $section->design ?? $builder->defaultDesign(),
        ];

        $section->update([
            'title' => $request->input('title', $section->title),
            'layout_variant' => $request->input('layout_variant', $section->layout_variant),
            'is_enabled' => $request->boolean('is_visible', true),
            'status' => 'draft',
            'content' => $mergedContent,
            'design' => $mergedDesign,
            'published_snapshot' => $publishedSnapshot,
        ]);

        if ($request->boolean('publish_immediately')) {
            $builder->publishPage($section->page_key, $request->user()?->id, "Updated & published {$section->title}");
        }

        return redirect()->route('admin.builder.index', ['page' => $section->page_key, 'active_section' => $section->id])
            ->with('success', $request->boolean('publish_immediately') ? 'Section saved and published live.' : 'Draft saved. Click Publish Layout to push live.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ordered_ids' => ['required', 'array'],
            'ordered_ids.*' => ['integer', 'exists:page_sections,id'],
        ]);

        foreach ($data['ordered_ids'] as $idx => $id) {
            PageSection::where('id', $id)->update(['sort_order' => $idx]);
        }

        return response()->json(['ok' => true]);
    }

    public function duplicateSection(PageSection $section): RedirectResponse
    {
        $copy = $section->replicate();
        $copy->title = ($section->title ?: $section->section_type).' (Copy)';
        $copy->sort_order = $section->sort_order + 1;
        $copy->status = 'draft';
        $copy->save();

        return redirect()->route('admin.builder.index', ['page' => $section->page_key, 'active_section' => $copy->id])
            ->with('success', 'Section duplicated.');
    }

    public function toggleVisibility(PageSection $section): RedirectResponse
    {
        $section->update(['is_enabled' => ! $section->is_enabled]);

        return back()->with('success', 'Section visibility toggled.');
    }

    public function destroySection(PageSection $section): RedirectResponse
    {
        $pageKey = $section->page_key;
        $section->delete();

        return redirect()->route('admin.builder.index', ['page' => $pageKey])->with('success', 'Section removed.');
    }

    public function publish(Request $request, BuilderService $builder): RedirectResponse
    {
        $pageKey = (string) $request->input('page_key', 'home');
        $label = (string) ($request->input('revision_label') ?: 'Published via Visual Builder');

        $rev = $builder->publishPage($pageKey, $request->user()?->id, $label);
        AuditLogService::log('builder.published', 'builder', "Published page '{$pageKey}' (Revision #{$rev->id})", $rev);

        return redirect()->route('admin.builder.index', ['page' => $pageKey])
            ->with('success', "Page '{$pageKey}' published live! Snapshot saved as Revision #{$rev->id}.");
    }

    public function rollback(Request $request, BuilderRevision $revision, BuilderService $builder): RedirectResponse
    {
        $builder->rollbackToRevision($revision, $request->user()?->id);
        AuditLogService::log('builder.rollback', 'builder', "Rolled back '{$revision->page_key}' to revision #{$revision->id}", $revision);

        return redirect()->route('admin.builder.index', ['page' => $revision->page_key])
            ->with('success', "Rolled back to Revision #{$revision->id} ({$revision->label}).");
    }

    public function saveTemplate(Request $request, BuilderService $builder): RedirectResponse
    {
        $data = $request->validate([
            'page_key' => ['required', 'string', 'max:80'],
            'name' => ['required', 'string', 'max:120'],
        ]);

        $tpl = $builder->saveAsTemplate($data['page_key'], $data['name'], $request->user()?->id);

        return back()->with('success', "Saved reusable layout template '{$tpl->name}'.");
    }

    public function applyTemplate(Request $request, SectionTemplate $template, BuilderService $builder): RedirectResponse
    {
        $pageKey = (string) $request->input('page_key', 'home');
        PageSection::where('page_key', $pageKey)->delete();

        $rows = $template->content['sections'] ?? [];
        foreach ($rows as $idx => $row) {
            PageSection::create([
                'page_key' => $pageKey,
                'section_type' => $row['section_type'],
                'layout_variant' => $row['layout_variant'] ?? 'default',
                'title' => $row['title'] ?? $row['section_type'],
                'sort_order' => $idx,
                'is_enabled' => $row['is_enabled'] ?? true,
                'status' => 'draft',
                'content' => $row['content'] ?? [],
                'design' => $row['design'] ?? $builder->defaultDesign(),
                'published_snapshot' => [
                    'layout_variant' => $row['layout_variant'] ?? 'default',
                    'content' => $row['content'] ?? [],
                    'design' => $row['design'] ?? $builder->defaultDesign(),
                ],
            ]);
        }

        return redirect()->route('admin.builder.index', ['page' => $pageKey])
            ->with('success', "Applied template '{$template->name}' to draft. Review and click Publish.");
    }
}
