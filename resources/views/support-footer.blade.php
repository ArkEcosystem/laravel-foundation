@props([
    'email', // Support email address shown in the copy box and used by the "Send Email" button...
    'documentationUrl' => null, // Hides the "Documentation" button when empty...
    'helpTitle' => trans('ui::pages.support-footer.help_title'),
    'helpDescription' => trans('ui::pages.support-footer.help_description'),
    'supportTitle' => trans('ui::pages.support-footer.support_title'),
    'supportDescription' => trans('ui::pages.support-footer.support_description'),
    'backgroundColor' => 'bg-theme-secondary-900',
    'borderColor' => 'border-theme-secondary-800',
    'sendEmailClass' => 'button-primary',
    'outlineButtonClass' => 'border-theme-turquoise-700 hover:border-theme-turquoise-600 hover:bg-theme-turquoise-600 hover:text-white', // Colors of the "Documentation" and "Copy" buttons...
])

<section {{ $attributes->class($backgroundColor) }}>
    <div class="mx-auto flex max-w-7xl flex-col sm:gap-3 sm:p-8 md:px-10 md:py-12 lg:flex-row">
        <div @class([
            'flex flex-1 flex-col px-8 py-6 sm:rounded-xl sm:border sm:p-0',
            $borderColor,
        ])>
            <div class="flex flex-1 flex-col items-start gap-4 sm:p-6">
                <div class="space-y-1">
                    <h3 class="text-lg font-semibold leading-[21px] text-theme-secondary-50">{{ $helpTitle }}</h3>

                    <p class="leading-7 text-theme-secondary-500">{{ $helpDescription }}</p>
                </div>

                @if ($documentationUrl)
                    <a href="{{ $documentationUrl }}" target="_blank" rel="noopener" @class([
                        'transition-default inline-flex w-full items-center justify-center rounded border px-5 py-3 font-semibold leading-5 text-white sm:w-auto',
                        $outlineButtonClass,
                    ])>
                        @lang('ui::pages.support-footer.documentation')
                    </a>
                @endif

                {{ $slot }}
            </div>

            @if (isset($bottom) && $bottom->isNotEmpty())
                <div @class(['my-6 border-t border-dashed sm:hidden', $borderColor])></div>

                <div {{ $bottom->attributes->class(['sm:border-t', $borderColor]) }}>
                    {{ $bottom }}
                </div>
            @endif
        </div>

        <div @class([
            'flex flex-1 flex-col gap-4 border-t px-8 py-6 sm:gap-6 sm:rounded-xl sm:border sm:p-6',
            $borderColor,
        ])>
            <div class="space-y-2">
                <h3 class="text-lg font-semibold leading-[21px] text-theme-secondary-50">{{ $supportTitle }}</h3>

                <p class="leading-7 text-theme-secondary-500">{{ $supportDescription }}</p>
            </div>

            <div class="flex flex-col gap-4">
                <div
                    class="flex flex-wrap items-center justify-between gap-2 rounded border border-theme-secondary-800 py-3 pl-4 pr-3">
                    <div class="flex min-w-0 items-center gap-2 text-theme-secondary-200">
                        <x-ark-icon name="paper-plane" size="sm" class="shrink-0" />

                        <span class="truncate text-lg font-semibold leading-[21px]">{{ $email }}</span>
                    </div>

                    <x-ark-clipboard :value="$email" :tooltip-content="trans('ui::pages.support-footer.copied')" :no-styling="true"
                        :class="\Illuminate\Support\Arr::toCssClasses([
                            'transition-default inline-flex items-center justify-center gap-2 rounded p-1 font-semibold leading-5 text-theme-secondary-50 sm:border sm:px-4 sm:py-1.5',
                            $outlineButtonClass,
                        ])">
                        <span class="sr-only sm:not-sr-only">@lang('ui::pages.support-footer.copy')</span>
                    </x-ark-clipboard>
                </div>

                <div class="flex flex-col gap-2">
                    <a href="mailto:{{ $email }}" @class([$sendEmailClass, 'w-full text-center'])>
                        @lang('ui::pages.support-footer.send_email')
                    </a>

                    <span class="text-xs font-semibold leading-[15px] text-theme-secondary-500">
                        @lang('ui::pages.support-footer.send_email_hint')
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>
