<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use App\Models\SystemNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $notifications = SystemNotification::where('audience', 'admin')
            ->where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', Auth::id()))
            ->orderByDesc('id')
            ->paginate(30);

        $templates = EmailTemplate::orderBy('id')->get();

        return view('admin.notifications.index', compact('notifications', 'templates'));
    }

    public function markAllRead(): RedirectResponse
    {
        SystemNotification::where('audience', 'admin')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }

    public function updateTemplate(Request $request, EmailTemplate $template): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:190'],
            'heading' => ['nullable', 'string', 'max:190'],
            'body_html' => ['required', 'string'],
        ]);

        $template->update([
            'subject' => $data['subject'],
            'heading' => $data['heading'] ?? null,
            'body_html' => $data['body_html'],
            'is_enabled' => $request->boolean('is_enabled'),
            'send_in_app' => $request->boolean('send_in_app'),
            'send_email' => $request->boolean('send_email'),
        ]);

        return back()->with('success', "Template '{$template->name}' updated.");
    }
}
