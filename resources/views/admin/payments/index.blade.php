@extends('layouts.admin')
@section('title', 'Payment Gateways')
@section('breadcrumbs')<span>Payments</span>@endsection

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold">Modular Payment Gateways</h1>
        <p class="text-sm text-slate-500">Configure offline Cash on Delivery, Manual Bank/UPI, and cryptographically verified Razorpay & Stripe gateways.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach($methods as $m)
            @php $cfg = $m->config ?? []; @endphp
            <form method="POST" action="{{ route('admin.payments.update', $m) }}" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-4 text-xs">
                @csrf @method('PUT')
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-mono uppercase text-amber-600">{{ $m->driver }}</span>
                        <h2 class="text-base font-bold">{{ $m->name }}</h2>
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="inline-flex items-center gap-1.5 font-semibold"><input type="checkbox" name="is_enabled" value="1" @checked($m->is_enabled)> Enabled</label>
                        @if(in_array($m->driver, ['razorpay', 'stripe']))
                            <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_sandbox" value="1" @checked($m->is_sandbox)> Sandbox</label>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block mb-1 font-medium">Checkout Title</label><input type="text" name="display_name" value="{{ $m->display_name }}" required class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2"></div>
                    <div><label class="block mb-1 font-medium">Extra Handling Fee</label><input type="number" step="0.01" name="extra_fee" value="{{ $m->extra_fee }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2"></div>
                </div>

                <div><label class="block mb-1 font-medium">Customer Description</label><input type="text" name="description" value="{{ $m->description }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2"></div>

                @if($m->driver === 'manual')
                    <div><label class="block mb-1 font-medium">Bank NEFT / Corporate UPI Instructions</label><textarea name="instructions" rows="3" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2">{{ $m->instructions }}</textarea></div>
                @endif

                @if($m->driver === 'razorpay')
                    <div class="grid grid-cols-2 gap-3">
                        <div><label class="block mb-1 font-medium">Razorpay Key ID</label><input type="text" name="key_id" value="{{ $cfg['key_id'] ?? '' }}" placeholder="rzp_test_..." class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono"></div>
                        <div><label class="block mb-1 font-medium">Razorpay Key Secret</label><input type="password" name="key_secret" value="{{ !empty($cfg['key_secret']) ? '••••••••' : '' }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono"></div>
                    </div>
                    <div><label class="block mb-1 font-medium">Webhook Secret (Endpoint: <code>{{ url('/webhooks/razorpay') }}</code>)</label><input type="password" name="webhook_secret" value="{{ !empty($cfg['webhook_secret']) ? '••••••••' : '' }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono"></div>
                @endif

                @if($m->driver === 'stripe')
                    <div class="grid grid-cols-2 gap-3">
                        <div><label class="block mb-1 font-medium">Publishable Key</label><input type="text" name="publishable_key" value="{{ $cfg['publishable_key'] ?? '' }}" placeholder="pk_test_..." class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono"></div>
                        <div><label class="block mb-1 font-medium">Secret Key</label><input type="password" name="secret_key" value="{{ !empty($cfg['secret_key']) ? '••••••••' : '' }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono"></div>
                    </div>
                    <div><label class="block mb-1 font-medium">Webhook Signing Secret (Endpoint: <code>{{ url('/webhooks/stripe') }}</code>)</label><input type="password" name="webhook_secret" value="{{ !empty($cfg['webhook_secret']) ? '••••••••' : '' }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 font-mono"></div>
                @endif

                <button class="w-full py-2.5 rounded-xl bg-amber-600 text-white font-semibold cursor-pointer">Save {{ $m->name }}</button>
            </form>
        @endforeach
    </div>
</div>
@endsection
