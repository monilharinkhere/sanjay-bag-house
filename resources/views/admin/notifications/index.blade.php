@extends('layouts.admin')
@section('title', 'Notifications & Email Templates')
@section('breadcrumbs')<span>Notifications</span>@endsection

@section('content')
<div class="space-y-6 text-xs">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">Notification Center & Transactional Email Templates</h1>
            <p class="text-sm text-slate-500">Real-time operational alerts and customizable HTML email templates with variable placeholders.</p>
        </div>
        <form method="POST" action="{{ route('admin.notifications.mark-all-read') }}">
            @csrf
            <button class="px-4 py-2 rounded-xl bg-amber-600 text-white font-semibold">Mark All Read</button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
            <h2 class="font-bold text-sm">Recent Admin Alerts</h2>
            @forelse($notifications as $n)
                <div class="p-3 rounded-xl {{ $n->read_at ? 'bg-slate-50 dark:bg-slate-950 opacity-75' : 'bg-amber-500/10 border border-amber-500/30' }} flex justify-between gap-3">
                    <div>
                        <div class="font-bold">{{ $n->title }}</div>
                        <div class="text-slate-500 mt-0.5">{{ $n->message }}</div>
                        @if($n->action_url)<a href="{{ $n->action_url }}" class="text-amber-600 font-semibold hover:underline mt-1 inline-block">Open →</a>@endif
                    </div>
                    <span class="text-slate-400 shrink-0">{{ $n->created_at?->diffForHumans() }}</span>
                </div>
            @empty
                <p class="text-slate-400 py-8 text-center">No notifications yet.</p>
            @endforelse
        </div>

        <div class="space-y-4">
            <h2 class="font-bold text-sm">Transactional Email Templates</h2>
            @foreach($templates as $tpl)
                <form method="POST" action="{{ route('admin.notifications.templates.update', $tpl) }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                    @csrf @method('PUT')
                    <div class="flex justify-between items-center">
                        <div><strong>{{ $tpl->name }}</strong> <code class="text-amber-600 ml-1">{{ $tpl->event_key }}</code></div>
                        <div class="flex gap-3">
                            <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_enabled" value="1" @checked($tpl->is_enabled)> Enabled</label>
                            <label class="inline-flex items-center gap-1"><input type="checkbox" name="send_in_app" value="1" @checked($tpl->send_in_app)> In-App</label>
                            <label class="inline-flex items-center gap-1"><input type="checkbox" name="send_email" value="1" @checked($tpl->send_email)> SMTP</label>
                        </div>
                    </div>
                    <input type="text" name="subject" value="{{ $tpl->subject }}" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">
                    <textarea name="body_html" rows="3" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono">{{ $tpl->body_html }}</textarea>
                    <button class="px-4 py-1.5 rounded-xl bg-slate-900 dark:bg-amber-600 text-white font-semibold">Save Template</button>
                </form>
            @endforeach
        </div>
    </div>
</div>
@endsection
