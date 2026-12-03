@php
    /** @var array $devCredit */
    $devCredit = $devCredit ?? ($settingsService->developerCreditConfig());
    $inlineMode = $inlineMode ?? false;
@endphp

@if(!empty($devCredit['should_render']))
    @php
        $styleVars = [];
        if (!empty($devCredit['text_color'])) {
            $styleVars[] = '--dev-credit-color: ' . $devCredit['text_color'];
        }
        if (!empty($devCredit['hover_color'])) {
            $styleVars[] = '--dev-credit-hover: ' . $devCredit['hover_color'];
        }
        $inlineStyle = implode('; ', $styleVars);

        $justifyClass = match ($devCredit['alignment'] ?? 'split') {
            'left' => 'justify-start text-left',
            'right' => 'justify-end text-right',
            'center' => 'justify-center text-center',
            default => 'justify-center sm:justify-end text-center sm:text-right',
        };
    @endphp

    @if($inlineMode)
        <div data-developer-credit
             class="inline-flex flex-wrap items-center justify-center gap-1.5 font-tech text-[11px] tracking-[0.14em] uppercase"
             style="color: var(--dev-credit-color, #88968A); {{ $inlineStyle }}">
            @if(!empty($devCredit['logo_path']))
                <img src="{{ $devCredit['logo_path'] }}"
                     alt="{{ $devCredit['name'] ?: 'Developer' }}"
                     loading="lazy"
                     onerror="this.style.display='none'"
                     class="h-4 w-auto object-contain opacity-85">
            @endif

            @if(!empty($devCredit['prefix']))
                <span class="opacity-85">{{ $devCredit['prefix'] }}</span>
            @endif

            @if(!empty($devCredit['show_heart']))
                <span class="text-[#D8BE8B]" aria-hidden="true">♥</span>
            @endif

            @if(!empty($devCredit['name']))
                @if(!empty($devCredit['url']))
                    <a href="{{ $devCredit['url'] }}"
                       data-no-transition
                       @if(!empty($devCredit['open_new_tab'])) target="_blank" @endif
                       @if(!empty($devCredit['rel'])) rel="{{ $devCredit['rel'] }}" @endif
                       class="font-bold underline-offset-4 hover:underline transition-colors"
                       style="color: var(--dev-credit-color, #D8BE8B);"
                       onmouseover="this.style.color='var(--dev-credit-hover, #F2F1EC)'"
                       onmouseout="this.style.color='var(--dev-credit-color, #D8BE8B)'">{{ $devCredit['name'] }}</a>
                @else
                    <span class="font-bold text-[#D8BE8B]" @if(!empty($devCredit['text_color'])) style="color: var(--dev-credit-color);" @endif>{{ $devCredit['name'] }}</span>
                @endif
            @endif

            @if(!empty($devCredit['year']))
                <span class="opacity-70">· {{ $devCredit['year'] }}</span>
            @endif

            @if(!empty($devCredit['custom_note']))
                <span class="opacity-75">{{ $devCredit['name'] || $devCredit['year'] ? '· ' : '' }}{{ $devCredit['custom_note'] }}</span>
            @endif
        </div>
    @else
        <div class="border-t border-white/[0.07] bg-[#0B120D]/80">
            <div class="store-container py-3.5 flex flex-wrap items-center {{ $justifyClass }}">
                <div data-developer-credit
                     class="inline-flex flex-wrap items-center gap-1.5 font-tech text-[11px] tracking-[0.14em] uppercase"
                     style="color: var(--dev-credit-color, #88968A); {{ $inlineStyle }}">
                    @if(!empty($devCredit['logo_path']))
                        <img src="{{ $devCredit['logo_path'] }}"
                             alt="{{ $devCredit['name'] ?: 'Developer' }}"
                             loading="lazy"
                             onerror="this.style.display='none'"
                             class="h-4 w-auto object-contain opacity-85">
                    @endif

                    @if(!empty($devCredit['prefix']))
                        <span class="opacity-85">{{ $devCredit['prefix'] }}</span>
                    @endif

                    @if(!empty($devCredit['show_heart']))
                        <span class="text-[#D8BE8B]" aria-hidden="true">♥</span>
                    @endif

                    @if(!empty($devCredit['name']))
                        @if(!empty($devCredit['url']))
                            <a href="{{ $devCredit['url'] }}"
                               data-no-transition
                               @if(!empty($devCredit['open_new_tab'])) target="_blank" @endif
                               @if(!empty($devCredit['rel'])) rel="{{ $devCredit['rel'] }}" @endif
                               class="font-bold underline-offset-4 hover:underline transition-colors"
                               style="color: var(--dev-credit-color, #D8BE8B);"
                               onmouseover="this.style.color='var(--dev-credit-hover, #F2F1EC)'"
                               onmouseout="this.style.color='var(--dev-credit-color, #D8BE8B)'">{{ $devCredit['name'] }}</a>
                        @else
                            <span class="font-bold text-[#D8BE8B]" @if(!empty($devCredit['text_color'])) style="color: var(--dev-credit-color);" @endif>{{ $devCredit['name'] }}</span>
                        @endif
                    @endif

                    @if(!empty($devCredit['year']))
                        <span class="opacity-70">· {{ $devCredit['year'] }}</span>
                    @endif

                    @if(!empty($devCredit['custom_note']))
                        <span class="opacity-75">{{ $devCredit['name'] || $devCredit['year'] ? '· ' : '' }}{{ $devCredit['custom_note'] }}</span>
                    @endif
                </div>
            </div>
        </div>
    @endif
@endif
