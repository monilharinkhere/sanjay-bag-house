@extends('layouts.admin')
@section('title', 'Website & Business Settings')
@section('breadcrumbs')<span>Website Settings</span>@endsection

@section('content')
@php
    $initialTab = $activeTab ?? request('tab', 'general');
@endphp
<div x-data="{
        tab: @js($initialTab),
        dcEnabled: {{ !empty($values['developer_credit_enabled']) ? 'true' : 'false' }},
        dcPrefix: @js((string) ($values['developer_credit_prefix'] ?? 'Designed & Developed by')),
        dcName: @js((string) ($values['developer_credit_name'] ?? '')),
        dcUrl: @js((string) ($values['developer_credit_url'] ?? '')),
        dcNewTab: {{ !empty($values['developer_credit_open_new_tab']) ? 'true' : 'false' }},
        dcNofollow: {{ !empty($values['developer_credit_rel_nofollow']) ? 'true' : 'false' }},
        dcHeart: {{ !empty($values['developer_credit_show_heart']) ? 'true' : 'false' }},
        dcNote: @js((string) ($values['developer_credit_custom_note'] ?? '')),
        dcYear: @js((string) ($values['developer_credit_year'] ?? '')),
        dcAlign: @js((string) ($values['developer_credit_alignment'] ?? 'split')),
        dcTextColor: @js((string) ($values['developer_credit_text_color'] ?? '')),
        dcHoverColor: @js((string) ($values['developer_credit_hover_color'] ?? '')),
        dcLogo: @js((string) ($values['developer_credit_logo_path'] ?? '')),
        dcVisibility: @js((string) ($values['developer_credit_visibility'] ?? 'all_pages')),
        footerCopyright: @js((string) ($values['footer_copyright'] ?? '')),
        get dcHasVisibleContent() {
            return (this.dcName && this.dcName.trim() !== '') || (this.dcNote && this.dcNote.trim() !== '') || (this.dcLogo && this.dcLogo.trim() !== '');
        }
     }" class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight">Website &amp; Business Settings</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Centralized store identity, footer &amp; developer credit, currency, GST taxation, invoicing, checkout, SMTP, social, and maintenance settings.</p>
    </div>

    <!-- Settings Tabs -->
    <div class="flex flex-wrap gap-2 border-b border-slate-200 dark:border-slate-800 pb-3 text-xs font-semibold">
        @foreach([
            'general' => 'Store & Branding',
            'footer_credit' => 'Footer Settings & Developer Credit',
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
        <input type="hidden" name="_active_tab" :value="tab">

        @foreach([
            'announcement_enabled',
            'tax_enabled',
            'prices_include_tax',
            'gst_enabled',
            'guest_checkout_enabled',
            'customer_registration_enabled',
            'smtp_enabled',
            'maintenance_mode',
            'developer_credit_enabled',
            'developer_credit_open_new_tab',
            'developer_credit_rel_nofollow',
            'developer_credit_show_heart',
        ] as $bKey)
            <input type="hidden" name="_present_booleans[]" value="{{ $bKey }}">
        @endforeach

        <!-- Tab 1: General & Branding -->
        <div x-show="tab === 'general'" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold mb-1">Store / Brand Name</label>
                <input type="text" name="store_name" value="{{ old('store_name', $values['store_name']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Brand Tagline</label>
                <input type="text" name="store_tagline" value="{{ old('store_tagline', $values['store_tagline']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold mb-1">Brand Description</label>
                <textarea name="store_description" rows="2" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">{{ old('store_description', $values['store_description']) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Primary Logo (Header Lockup)</label>
                @if(!empty($values['logo_path']))
                    <div class="mb-2.5 inline-flex items-center rounded-xl bg-[#0E1510] border border-slate-700 px-4 py-2.5 shadow-xs">
                        <img src="{{ $values['logo_path'] }}" alt="Primary Logo" class="h-10 w-auto max-w-[220px] object-contain">
                    </div>
                @endif
                <input type="file" name="logo_file" accept="image/*" class="block text-xs">
                <input type="text" name="logo_path" value="{{ old('logo_path', $values['logo_path']) }}" placeholder="Or paste media URL" class="mt-2 w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Secondary / Stacked Logo (Footer &amp; Sign-In)</label>
                @if(!empty($values['logo_dark_path']))
                    <div class="mb-2.5 inline-flex items-center rounded-xl bg-[#0E1510] border border-slate-700 px-4 py-2.5 shadow-xs">
                        <img src="{{ $values['logo_dark_path'] }}" alt="Secondary Logo" class="h-12 w-auto max-w-[180px] object-contain">
                    </div>
                @endif
                <input type="file" name="logo_dark_file" accept="image/*" class="block text-xs">
                <input type="text" name="logo_dark_path" value="{{ old('logo_dark_path', $values['logo_dark_path']) }}" placeholder="Or paste media URL" class="mt-2 w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold mb-1">Favicon</label>
                @if(!empty($values['favicon_path']))
                    <div class="mb-2.5 inline-flex items-center gap-2 rounded-xl bg-[#0E1510] border border-slate-700 px-3 py-2 shadow-xs">
                        <img src="{{ $values['favicon_path'] }}" alt="Favicon" class="w-8 h-8 rounded object-contain">
                        <span class="text-[11px] font-mono text-slate-300">{{ $values['favicon_path'] }}</span>
                    </div>
                @endif
                <input type="file" name="favicon_file" accept="image/*,.ico" class="block text-xs">
                <input type="text" name="favicon_path" value="{{ old('favicon_path', $values['favicon_path']) }}" placeholder="Or paste favicon URL" class="mt-2 w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-2 text-xs">
            </div>
            <div class="md:col-span-2 pt-3 border-t border-slate-100 dark:border-slate-800 space-y-3">
                <label class="inline-flex items-center gap-2 text-sm font-medium cursor-pointer">
                    <input type="checkbox" name="announcement_enabled" value="1" @checked($values['announcement_enabled'])>
                    <span>Display Top Announcement Bar</span>
                </label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold mb-1">Announcement Text</label>
                        <input type="text" name="announcement_text" value="{{ old('announcement_text', $values['announcement_text']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Announcement Link URL</label>
                        <input type="text" name="announcement_url" value="{{ old('announcement_url', $values['announcement_url']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2 text-sm">
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 2: Footer Settings -> Developer Credit -->
        <div x-cloak x-show="tab === 'footer_credit'" class="space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pb-6 border-b border-slate-200 dark:border-slate-800">
                <div class="md:col-span-2">
                    <h2 class="text-base font-bold">Footer Identity &amp; Copyright</h2>
                    <p class="text-xs text-slate-500">Global manifesto text and legal copyright statement displayed across the storefront footer.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Footer Brand Manifesto / Blurb</label>
                    <textarea name="footer_about" rows="2" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2 text-sm">{{ old('footer_about', $values['footer_about']) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Footer Copyright Text</label>
                    <input type="text" name="footer_copyright" x-model="footerCopyright" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <!-- Developer Credit Module -->
            <div class="space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 text-[11px] font-mono uppercase tracking-widest text-amber-600 mb-1">
                            <span>Website Settings → Footer Settings → Developer Credit</span>
                        </div>
                        <h2 class="text-lg font-bold">Dynamic Developer Credit Management</h2>
                        <p class="text-xs text-slate-500">100% database-driven footer attribution with real-time live preview, visibility rules, and automatic empty-state hiding.</p>
                    </div>

                    <label class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 cursor-pointer">
                        <input type="checkbox" name="developer_credit_enabled" value="1" x-model="dcEnabled" class="rounded">
                        <span class="text-xs font-bold" x-text="dcEnabled ? 'Developer Credit Enabled' : 'Developer Credit Hidden'"></span>
                    </label>
                </div>

                <!-- Live Dark Luxury Footer Preview -->
                <div class="rounded-2xl overflow-hidden border border-slate-300 dark:border-slate-700 shadow-sm">
                    <div class="px-4 py-2 bg-slate-100 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between text-[11px] font-semibold text-slate-600 dark:text-slate-300">
                        <span>Live Storefront Footer Preview</span>
                        <span class="font-mono text-[10px]" x-text="!dcEnabled ? 'STATUS: AUTO-HIDDEN (DISABLED)' : (!dcHasVisibleContent ? 'STATUS: AUTO-HIDDEN (EMPTY CONTENT)' : (dcVisibility === 'homepage_only' ? 'VISIBLE: HOMEPAGE ONLY' : 'VISIBLE: ALL STOREFRONT PAGES'))"></span>
                    </div>

                    <div class="bg-[#0E1610] text-[#F2F1EC]">
                        <div class="px-6 py-5 flex flex-col sm:flex-row items-center justify-between gap-4 font-mono text-[11px] uppercase tracking-[0.16em] text-[#88968A]">
                            <div x-text="footerCopyright || '© 2026 Sanjay Bag House'"></div>

                            <template x-if="dcEnabled && dcHasVisibleContent && dcAlign === 'split'">
                                <div class="inline-flex flex-wrap items-center gap-1.5" :style="dcTextColor ? `color: ${dcTextColor}` : 'color: #88968A'">
                                    <template x-if="dcLogo">
                                        <img :src="dcLogo" alt="" class="h-4 w-auto object-contain">
                                    </template>
                                    <span x-show="dcPrefix" x-text="dcPrefix"></span>
                                    <span x-show="dcHeart" class="text-[#D8BE8B]">♥</span>
                                    <template x-if="dcName && dcUrl">
                                        <a :href="dcUrl" target="_blank" rel="noopener noreferrer" class="font-bold underline" :style="dcTextColor ? `color: ${dcTextColor}` : 'color: #D8BE8B'" x-text="dcName"></a>
                                    </template>
                                    <template x-if="dcName && !dcUrl">
                                        <span class="font-bold text-[#D8BE8B]" :style="dcTextColor ? `color: ${dcTextColor}` : ''" x-text="dcName"></span>
                                    </template>
                                    <span x-show="dcYear" x-text="'· ' + dcYear"></span>
                                    <span x-show="dcNote" x-text="(dcName || dcYear ? '· ' : '') + dcNote"></span>
                                </div>
                            </template>

                            <div class="flex items-center gap-4 text-[10px]">
                                <span>PRIVACY</span>
                                <span>TERMS</span>
                            </div>
                        </div>

                        <template x-if="dcEnabled && dcHasVisibleContent && dcAlign !== 'split'">
                            <div class="border-t border-white/10 bg-[#0B120D] px-6 py-3 flex flex-wrap items-center font-mono text-[11px] uppercase tracking-[0.14em]"
                                 :class="{
                                    'justify-start text-left': dcAlign === 'left',
                                    'justify-center text-center': dcAlign === 'center',
                                    'justify-end text-right': dcAlign === 'right'
                                 }"
                                 :style="dcTextColor ? `color: ${dcTextColor}` : 'color: #88968A'">
                                <div class="inline-flex flex-wrap items-center gap-1.5">
                                    <template x-if="dcLogo">
                                        <img :src="dcLogo" alt="" class="h-4 w-auto object-contain">
                                    </template>
                                    <span x-show="dcPrefix" x-text="dcPrefix"></span>
                                    <span x-show="dcHeart" class="text-[#D8BE8B]">♥</span>
                                    <template x-if="dcName && dcUrl">
                                        <a :href="dcUrl" target="_blank" rel="noopener noreferrer" class="font-bold underline" :style="dcTextColor ? `color: ${dcTextColor}` : 'color: #D8BE8B'" x-text="dcName"></a>
                                    </template>
                                    <template x-if="dcName && !dcUrl">
                                        <span class="font-bold text-[#D8BE8B]" :style="dcTextColor ? `color: ${dcTextColor}` : ''" x-text="dcName"></span>
                                    </template>
                                    <span x-show="dcYear" x-text="'· ' + dcYear"></span>
                                    <span x-show="dcNote" x-text="(dcName || dcYear ? '· ' : '') + dcNote"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- 14 Developer Credit Configuration Fields -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Prefix Text</label>
                        <input type="text" name="developer_credit_prefix" x-model="dcPrefix" maxlength="120"
                               placeholder="Designed & Developed by"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Developer / Studio / Agency Name</label>
                        <input type="text" name="developer_credit_name" x-model="dcName" maxlength="140"
                               placeholder="e.g. Sanjay Studio Digital"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Developer Website / Portfolio URL</label>
                        <input type="url" name="developer_credit_url" x-model="dcUrl" maxlength="255"
                               placeholder="https://studio.example.com (optional)"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Optional Year Display</label>
                        <input type="text" name="developer_credit_year" x-model="dcYear" maxlength="20"
                               placeholder="e.g. 2026 (leave blank to omit)"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold mb-1">Optional Custom Note / Suffix</label>
                        <input type="text" name="developer_credit_custom_note" x-model="dcNote" maxlength="180"
                               placeholder="e.g. Crafted in Ahmedabad · Bespoke Commerce"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Footer Alignment &amp; Placement</label>
                        <select name="developer_credit_alignment" x-model="dcAlign"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
                            <option value="split">Integrated in Bottom Copyright Bar</option>
                            <option value="center">Dedicated Sub-Bar — Center Aligned</option>
                            <option value="left">Dedicated Sub-Bar — Left Aligned</option>
                            <option value="right">Dedicated Sub-Bar — Right Aligned</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Page Visibility Scope</label>
                        <select name="developer_credit_visibility" x-model="dcVisibility"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
                            <option value="all_pages">All Storefront Pages</option>
                            <option value="homepage_only">Homepage Only</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Optional Small Developer Badge / Logo</label>
                        <input type="file" name="developer_credit_logo_file" accept="image/*" class="text-xs block mb-1.5">
                        <input type="text" name="developer_credit_logo_path" x-model="dcLogo" placeholder="Or paste badge URL (/storage/...)"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3 py-1.5 text-xs">
                        @if(!empty($values['developer_credit_logo_path']))
                            <label class="inline-flex items-center gap-1.5 text-[11px] text-rose-600 mt-1 cursor-pointer">
                                <input type="checkbox" name="remove_developer_credit_logo" value="1">
                                <span>Remove current badge logo</span>
                            </label>
                        @endif
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Custom Text Color (Optional Hex)</label>
                        <div class="flex items-center gap-2">
                            <input type="text" name="developer_credit_text_color" x-model="dcTextColor" placeholder="#88968A"
                                   class="flex-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2 text-sm font-mono">
                            <button type="button" @click="dcTextColor = ''" class="px-2.5 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-xs cursor-pointer">Default</button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1">Custom Link Hover Color (Optional Hex)</label>
                        <div class="flex items-center gap-2">
                            <input type="text" name="developer_credit_hover_color" x-model="dcHoverColor" placeholder="#F2F1EC"
                                   class="flex-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2 text-sm font-mono">
                            <button type="button" @click="dcHoverColor = ''" class="px-2.5 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-xs cursor-pointer">Default</button>
                        </div>
                    </div>

                    <div class="flex flex-col justify-center gap-2 pt-2">
                        <label class="inline-flex items-center gap-2 text-xs font-medium cursor-pointer">
                            <input type="checkbox" name="developer_credit_open_new_tab" value="1" x-model="dcNewTab">
                            <span>Open Link in New Tab (<code>target="_blank"</code>)</span>
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-medium cursor-pointer">
                            <input type="checkbox" name="developer_credit_rel_nofollow" value="1" x-model="dcNofollow">
                            <span>Add <code>rel="nofollow"</code> Attribute</span>
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-medium cursor-pointer">
                            <input type="checkbox" name="developer_credit_show_heart" value="1" x-model="dcHeart">
                            <span>Show Subtle Heart Indicator (♥)</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 3: Contact & Address -->
        <div x-cloak x-show="tab === 'contact'" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold mb-1">Legal Entity Name</label>
                <input type="text" name="business_legal_name" value="{{ old('business_legal_name', $values['business_legal_name']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Public Support / Concierge Email</label>
                <input type="email" name="store_email" value="{{ old('store_email', $values['store_email']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Support Phone</label>
                <input type="text" name="support_phone" value="{{ old('support_phone', $values['support_phone']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">WhatsApp Number</label>
                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $values['whatsapp_number']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold mb-1">Street Address</label>
                <input type="text" name="business_address_line1" value="{{ old('business_address_line1', $values['business_address_line1']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">City</label>
                <input type="text" name="business_city" value="{{ old('business_city', $values['business_city']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">State / Province</label>
                <input type="text" name="business_state" value="{{ old('business_state', $values['business_state']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">PIN / Postal Code</label>
                <input type="text" name="business_postal_code" value="{{ old('business_postal_code', $values['business_postal_code']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Store Hours</label>
                <input type="text" name="store_hours" value="{{ old('store_hours', $values['store_hours']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <!-- Tab 4: Currency, Tax & Indian GST -->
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
                <input type="text" name="currency_symbol" value="{{ old('currency_symbol', $values['currency_symbol']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Time Zone</label>
                <input type="text" name="timezone" value="{{ old('timezone', $values['timezone']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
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
                <input type="number" step="0.01" name="default_tax_rate" value="{{ old('default_tax_rate', $values['default_tax_rate']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Reduced Tax Rate (%)</label>
                <input type="number" step="0.01" name="reduced_tax_rate" value="{{ old('reduced_tax_rate', $values['reduced_tax_rate']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Business GSTIN</label>
                <input type="text" name="business_gstin" value="{{ old('business_gstin', $values['business_gstin']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm font-mono uppercase">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Dispatch Origin State (for GST)</label>
                <input type="text" name="business_origin_state" value="{{ old('business_origin_state', $values['business_origin_state']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <!-- Tab 5: Invoices & Checkout -->
        <div x-cloak x-show="tab === 'invoice_checkout'" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold mb-1">Order Number Prefix</label>
                <input type="text" name="order_prefix" value="{{ old('order_prefix', $values['order_prefix']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">GST Tax Invoice Prefix</label>
                <input type="text" name="invoice_prefix" value="{{ old('invoice_prefix', $values['invoice_prefix']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm font-mono">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold mb-1">Invoice Footer &amp; Warranty Declaration</label>
                <textarea name="invoice_footer_note" rows="2" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2 text-sm">{{ old('invoice_footer_note', $values['invoice_footer_note']) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Free Shipping Threshold</label>
                <input type="number" step="0.01" name="free_shipping_threshold" value="{{ old('free_shipping_threshold', $values['free_shipping_threshold']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Minimum Order Value</label>
                <input type="number" step="0.01" name="min_order_amount" value="{{ old('min_order_amount', $values['min_order_amount']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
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

        <!-- Tab 6: SMTP, Social & Analytics -->
        <div x-cloak x-show="tab === 'smtp_social'" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="inline-flex items-center gap-2 text-sm font-medium">
                    <input type="checkbox" name="smtp_enabled" value="1" @checked($values['smtp_enabled'])>
                    <span>Use Custom SMTP Server for Outbound Transactional Emails</span>
                </label>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">SMTP Host</label>
                <input type="text" name="smtp_host" value="{{ old('smtp_host', $values['smtp_host']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">SMTP Port</label>
                <input type="number" name="smtp_port" value="{{ old('smtp_port', $values['smtp_port']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">SMTP Username</label>
                <input type="text" name="smtp_username" value="{{ old('smtp_username', $values['smtp_username']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">SMTP Password</label>
                <input type="password" name="smtp_password" value="" placeholder="Leave blank to keep existing password" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Instagram URL</label>
                <input type="text" name="social_instagram" value="{{ old('social_instagram', $values['social_instagram']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Facebook URL</label>
                <input type="text" name="social_facebook" value="{{ old('social_facebook', $values['social_facebook']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Google Analytics 4 Measurement ID</label>
                <input type="text" name="google_analytics_id" value="{{ old('google_analytics_id', $values['google_analytics_id']) }}" placeholder="G-XXXXXXXXXX" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Google Search Console Verification Meta Token</label>
                <input type="text" name="google_search_console_verification" value="{{ old('google_search_console_verification', $values['google_search_console_verification']) }}" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm font-mono">
            </div>
        </div>

        <!-- Tab 7: Maintenance -->
        <div x-cloak x-show="tab === 'maintenance'" class="space-y-4">
            <label class="inline-flex items-center gap-2.5 text-sm font-semibold text-amber-600">
                <input type="checkbox" name="maintenance_mode" value="1" @checked($values['maintenance_mode'])>
                <span>Enable Storefront Maintenance Mode (Signed-in administrators still see the live storefront)</span>
            </label>
            <div>
                <label class="block text-xs font-semibold mb-1">Public Maintenance Message</label>
                <textarea name="maintenance_message" rows="3" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent px-3.5 py-2.5 text-sm">{{ old('maintenance_message', $values['maintenance_message']) }}</textarea>
            </div>
        </div>

        @adminCan('settings.edit')
        <div class="pt-4 border-t border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
            <div>
                <button x-cloak x-show="tab === 'footer_credit'"
                        type="submit"
                        form="reset-developer-credit-form"
                        onclick="return confirm('Restore Developer Credit settings back to default values?')"
                        class="px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">
                    Reset Developer Credit to Default
                </button>
            </div>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold cursor-pointer">
                Save Configuration Changes
            </button>
        </div>
        @endadminCan
    </form>

    @adminCan('settings.edit')
    <form id="reset-developer-credit-form" method="POST" action="{{ route('admin.settings.developer-credit.reset') }}" class="hidden">
        @csrf
    </form>
    @endadminCan
</div>
@endsection
