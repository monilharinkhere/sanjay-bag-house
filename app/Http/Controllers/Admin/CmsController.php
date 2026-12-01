<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\CmsPage;
use App\Models\ContactSubmission;
use App\Models\Faq;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CmsController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'pages');
        $pages = CmsPage::orderBy('page_type')->orderBy('title')->get();
        $posts = BlogPost::with('author')->orderByDesc('published_at')->orderByDesc('id')->get();
        $faqs = Faq::orderBy('category')->orderBy('sort_order')->get();
        $submissions = ContactSubmission::orderByDesc('id')->paginate(25);

        $editPage = $request->filled('edit_page') ? CmsPage::find($request->integer('edit_page')) : null;
        $editPost = $request->filled('edit_post') ? BlogPost::find($request->integer('edit_post')) : null;

        return view('admin.cms.index', compact(
            'tab',
            'pages',
            'posts',
            'faqs',
            'submissions',
            'editPage',
            'editPost'
        ));
    }

    public function savePage(Request $request, AuditLogService $audit): RedirectResponse
    {
        $id = $request->input('id');
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'slug' => ['nullable', 'string', 'max:190', Rule::unique('cms_pages', 'slug')->ignore($id)],
            'page_type' => ['required', 'in:standard,legal,landing,promotional'],
            'template' => ['required', 'in:default,editorial,wide,builder'],
            'status' => ['required', 'in:published,draft'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'content' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ]);

        $slug = Str::slug(($data['slug'] ?? '') ?: $data['title']);
        $payload = array_merge($data, [
            'slug' => $slug,
            'published_at' => $data['status'] === 'published' ? now() : null,
        ]);

        $page = $id ? tap(CmsPage::findOrFail($id))->update($payload) : CmsPage::create($payload);
        $audit->record('cms_page.saved', 'cms', "Saved CMS page {$page->title}", $page);

        return redirect()->route('admin.cms.index', ['tab' => 'pages'])->with('success', "Page '{$page->title}' saved.");
    }

    public function destroyPage(CmsPage $page): RedirectResponse
    {
        if ($page->is_system) {
            return back()->with('error', 'System policy pages cannot be deleted, only edited.');
        }
        $page->delete();

        return back()->with('success', 'CMS page deleted.');
    }

    public function savePost(Request $request, AuditLogService $audit): RedirectResponse
    {
        $id = $request->input('id');
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'slug' => ['nullable', 'string', 'max:190', Rule::unique('blog_posts', 'slug')->ignore($id)],
            'category_name' => ['required', 'string', 'max:80'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'content' => ['required', 'string'],
            'featured_image' => ['nullable', 'string', 'max:255'],
            'reading_time_minutes' => ['nullable', 'integer', 'min:1', 'max:60'],
            'status' => ['required', 'in:published,draft'],
            'meta_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ]);

        $payload = array_merge($data, [
            'slug' => Str::slug(($data['slug'] ?? '') ?: $data['title']),
            'author_id' => Auth::id(),
            'reading_time_minutes' => (int) ($data['reading_time_minutes'] ?? 4),
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $data['status'] === 'published' ? now() : null,
        ]);

        $post = $id ? tap(BlogPost::findOrFail($id))->update($payload) : BlogPost::create($payload);
        $audit->record('blog_post.saved', 'cms', "Saved journal article {$post->title}", $post);

        return redirect()->route('admin.cms.index', ['tab' => 'blog'])->with('success', "Journal article '{$post->title}' saved.");
    }

    public function destroyPost(BlogPost $post): RedirectResponse
    {
        $post->delete();

        return back()->with('success', 'Journal article deleted.');
    }

    public function storeFaq(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required', 'string', 'max:80'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:3000'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        Faq::create([
            'category' => $data['category'],
            'question' => $data['question'],
            'answer' => $data['answer'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => true,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('admin.cms.index', ['tab' => 'faqs'])->with('success', 'FAQ item added.');
    }

    public function destroyFaq(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return back()->with('success', 'FAQ item deleted.');
    }

    public function updateSubmission(Request $request, ContactSubmission $submission): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,in_progress,resolved,archived'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $submission->update([
            'status' => $data['status'],
            'admin_notes' => $data['admin_notes'] ?? $submission->admin_notes,
            'replied_at' => $data['status'] === 'resolved' ? ($submission->replied_at ?? now()) : $submission->replied_at,
        ]);

        return redirect()->route('admin.cms.index', ['tab' => 'inbox'])->with('success', 'Inquiry status updated.');
    }
}
