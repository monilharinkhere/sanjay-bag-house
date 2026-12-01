@extends('layouts.admin')
@section('title', 'Business Settings')
@section('breadcrumbs')<span>Business Settings</span>@endsection

@section('content')
<div x-data="{ tab: 'general' }" class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight">Business Configuration</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Centralized store identity, currency, GST taxation, invoicing, checkout, SMTP, social, and maintenance settings.</p>
    </div>

    <!-- Settings Tabs -->
    <div class="flex flex-wrap gap-2 border-b border-slate-200 dark:border-slate-800 pb-3 text-xs font-semibold">
        @foreach([
            'general' => 'Store & Branding',
            'contact' => 'Address & Contact',
            'currency_tax' => 'Currency, Tax & GST',
            'invoice_checkout' => 'Invoices & Checkout',
            'smtp_social' => 'SMTP, Social & Analytics',
            'maintenance' => 'Maintenance Mode',
        ] as $tKey => $tLabel)
            <button type="button" @click="tab = '{{ $tKey }}'"
                    :class="tab === '{{ $tKey }}' ? 'bg-slate-900 dark:bg-amber-600 text-white' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-800'"
                    class="px-3.5 py-2 rounded-xl transition cursor-pointer">
                {{ $tLabel }}
            </button>
        @endforeach
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data"
          class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 space-y-6">
        @csrf
        @foreach(['announcement_enabled', 'tax_enabled', 'prices_include_tax', 'gst_enabled', 'guest_checkout_enabled', 'customer_registration_enabled', 'smtp_enabled', 'maintenance_mode'] as $bKey)
            <input type="hidden" name="_present_booleans[]" value="{{ $bKey }}">
        @endforeach

        <!-- Tab 1: General & Branding -->
        <div x-show="tab === 'general'" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold mb-1">Store / Brand Name</label>
                <input type="text" name="store_name" value="{{ $values['store_name'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Brand Tagline</label>
                <input type="text" name="store_tagline" value="{{ $values['store_tagline'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold mb-1">Brand Description</label>
                <textarea name="store_description" rows="2" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">{{ $values['store_description'] }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Primary Logo (Light Header)</label>
                @if(!empty($values['logo_path']))
                    <img src="{{ $values['logo_path'] }}" alt="Logo" class="h-9 mb-2 object-contain">
                @endif
                <input type="file" name="logo_file" accept="image/*" class="text-xs">
                <input type="text" name="logo_path" value="{{ $values['logo_path'] }}" placeholder="Or paste media URL" class="mt-2 w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Favicon</label>
                <input type="file" name="favicon_file" accept="image/*,.ico" class="text-xs">
                <input type="text" name="favicon_path" value="{{ $values['favicon_path'] }}" placeholder="Or paste favicon URL" class="mt-2 w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
            </div>
            <div class="md:col-span-2 pt-3 border-t border-slate-100 dark:border-slate-800 space-y-3">
                <label class="inline-flex items-center gap-2 text-sm font-medium cursor-pointer">
                    <input type="checkbox" name="announcement_enabled" value="1" @checked($values['announcement_enabled'])>
                    <span>Display Top Announcement Bar</span>
                </label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold mb-1">Announcement Text</label>
                        <input type="text" name="announcement_text" value="{{ $values['announcement_text'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Announcement Link URL</label>
                        <input type="text" name="announcement_url" value="{{ $values['announcement_url'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2 text-sm">
                    </div>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Footer Brand Blurb</label>
                <textarea name="footer_about" rows="2" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2 text-sm">{{ $values['footer_about'] }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Footer Copyright Text</label>
                <input type="text" name="footer_copyright" value="{{ $values['footer_copyright'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <!-- Tab 2: Contact & Address -->
        <div x-cloak x-show="tab === 'contact'" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold mb-1">Legal Entity Name</label>
                <input type="text" name="business_legal_name" value="{{ $values['business_legal_name'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Public Support / Concierge Email</label>
                <input type="email" name="store_email" value="{{ $values['store_email'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Support Phone</label>
                <input type="text" name="support_phone" value="{{ $values['support_phone'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">WhatsApp Number</label>
                <input type="text" name="whatsapp_number" value="{{ $values['whatsapp_number'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold mb-1">Street Address</label>
                <input type="text" name="business_address_line1" value="{{ $values['business_address_line1'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">City</label>
                <input type="text" name="business_city" value="{{ $values['business_city'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">State / Province</label>
                <input type="text" name="business_state" value="{{ $values['business_state'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">PIN / Postal Code</label>
                <input type="text" name="business_postal_code" value="{{ $values['business_postal_code'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Store Hours</label>
                <input type="text" name="store_hours" value="{{ $values['store_hours'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <!-- Tab 3: Currency, Tax & Indian GST -->
        <div x-cloak x-show="tab === 'currency_tax'" class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-semibold mb-1">Currency Code</label>
                <select name="currency_code" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
                    @foreach(['INR', 'USD', 'EUR', 'GBP', 'AED'] as $cc)
                        <option value="{{ $cc }}" @selected($values['currency_code'] === $cc)>{{ $cc }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Currency Symbol</label>
                <input type="text" name="currency_symbol" value="{{ $values['currency_symbol'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Time Zone</label>
                <input type="text" name="timezone" value="{{ $values['timezone'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>

            <div class="md:col-span-3 pt-4 border-t border-slate-100 dark:border-slate-800 flex flex-wrap gap-6">
                <label class="inline-flex items-center gap-2 text-sm font-medium">
                    <input type="checkbox" name="tax_enabled" value="1" @checked($values['tax_enabled'])>
                    <span>Enable Tax Calculation</span>
                </label>
                <label class="inline-flex items-center gap-2 text-sm font-medium">
                    <input type="checkbox" name="prices_include_tax" value="1" @checked($values['prices_include_tax'])>
                    <span>Catalog Prices Include Tax</span>
                </label>
                <label class="inline-flex items-center gap-2 text-sm font-medium">
                    <input type="checkbox" name="gst_enabled" value="1" @checked($values['gst_enabled'])>
                    <span>Indian GST Split (CGST+SGST Intra-state / IGST Inter-state)</span>
                </label>
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1">Standard Tax / GST Rate (%)</label>
                <input type="number" step="0.01" name="default_tax_rate" value="{{ $values['default_tax_rate'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Reduced Tax Rate (%)</label>
                <input type="number" step="0.01" name="reduced_tax_rate" value="{{ $values['reduced_tax_rate'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Business GSTIN</label>
                <input type="text" name="business_gstin" value="{{ $values['business_gstin'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm font-mono uppercase">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Dispatch Origin State (for GST)</label>
                <input type="text" name="business_origin_state" value="{{ $values['business_origin_state'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <!-- Tab 4: Invoices & Checkout -->
        <div x-cloak x-show="tab === 'invoice_checkout'" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold mb-1">Order Number Prefix</label>
                <input type="text" name="order_prefix" value="{{ $values['order_prefix'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">GST Tax Invoice Prefix</label>
                <input type="text" name="invoice_prefix" value="{{ $values['invoice_prefix'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm font-mono">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold mb-1">Invoice Footer & Warranty Declaration</label>
                <textarea name="invoice_footer_note" rows="2" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2 text-sm">{{ $values['invoice_footer_note'] }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Free Shipping Threshold</label>
                <input type="number" step="0.01" name="free_shipping_threshold" value="{{ $values['free_shipping_threshold'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Minimum Order Value</label>
                <input type="number" step="0.01" name="min_order_amount" value="{{ $values['min_order_amount'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div class="md:col-span-2 flex flex-wrap gap-6 pt-2">
                <label class="inline-flex items-center gap-2 text-sm font-medium">
                    <input type="checkbox" name="guest_checkout_enabled" value="1" @checked($values['guest_checkout_enabled'])>
                    <span>Allow Guest Checkout</span>
                </label>
                <label class="inline-flex items-center gap-2 text-sm font-medium">
                    <input type="checkbox" name="customer_registration_enabled" value="1" @checked($values['customer_registration_enabled'])>
                    <span>Allow New Customer Account Registration</span>
                </label>
            </div>
        </div>

        <!-- Tab 5: SMTP, Social & Analytics -->
        <div x-cloak x-show="tab === 'smtp_social'" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="inline-flex items-center gap-2 text-sm font-medium">
                    <input type="checkbox" name="smtp_enabled" value="1" @checked($values['smtp_enabled'])>
                    <span>Use Custom SMTP Server for Outbound Transactional Emails</span>
                </label>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">SMTP Host</label>
                <input type="text" name="smtp_host" value="{{ $values['smtp_host'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">SMTP Port</label>
                <input type="number" name="smtp_port" value="{{ $values['smtp_port'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">SMTP Username</label>
                <input type="text" name="smtp_username" value="{{ $values['smtp_username'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">SMTP Password</label>
                <input type="password" name="smtp_password" value="" placeholder="Leave blank to keep existing password" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Instagram URL</label>
                <input type="text" name="social_instagram" value="{{ $values['social_instagram'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Facebook URL</label>
                <input type="text" name="social_facebook" value="{{ $values['social_facebook'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Google Analytics 4 Measurement ID</label>
                <input type="text" name="google_analytics_id" value="{{ $values['google_analytics_id'] }}" placeholder="G-XXXXXXXXXX" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Google Search Console Verification Meta Token</label>
                <input type="text" name="google_search_console_verification" value="{{ $values['google_search_console_verification'] }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm font-mono">
            </div>
        </div>

        <!-- Tab 6: Maintenance -->
        <div x-cloak x-show="tab === 'maintenance'" class="space-y-4">
            <label class="inline-flex items-center gap-2.5 text-sm font-semibold text-amber-600">
                <input type="checkbox" name="maintenance_mode" value="1" @checked($values['maintenance_mode'])>
                <span>Enable Storefront Maintenance Mode (Signed-in administrators still see the live storefront)</span>
            </label>
            <div>
                <label class="block text-xs font-semibold mb-1">Public Maintenance Message</label>
                <textarea name="maintenance_message" rows="3" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">{{ $values['maintenance_message'] }}</textarea>
            </div>
        </div>

        @adminCan('settings.edit')
        <div class="pt-4 border-t border-slate-200 dark:border-slate-800 flex justify-end">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold cursor-pointer">
                Save Configuration Changes
            </button>
        </div>
        @endadminCan
    </form>
</div>
@endsection
