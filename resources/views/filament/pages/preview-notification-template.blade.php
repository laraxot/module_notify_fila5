<?php

declare(strict_types=1);
?>
@php($preview = $this->preview())
<x-filament::page>
    <x-filament::card>
        <div class="space-y-6">
            <div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ $preview['subject'] }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ $this->record->name }}
                </p>
            </div>

            <div class="space-y-4">
                <div>
                    <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100">
                        {{ __('notify::preview_notification_template.sections.text_version.title') }}
                    </h4>
                    <div class="fi-prose mt-2 max-w-none">
                        <pre class="whitespace-pre-wrap">{{ $preview['body_text'] }}</pre>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100">
                        {{ __('notify::preview_notification_template.sections.html_version.title') }}
                    </h4>
                    {{-- Corpo scritto da un redattore: isolato in un iframe senza permessi, nessuno script gira nella sessione di chi guarda. --}}
                    <iframe
                        sandbox
                        title="{{ __('notify::preview_notification_template.sections.html_version.title') }}"
                        srcdoc="{{ $preview['body_html'] }}"
                        class="mt-2 w-full rounded-lg border border-gray-200 bg-white dark:border-gray-700"
                        style="height: 32rem"
                    ></iframe>
                </div>
            </div>
        </div>
    </x-filament::card>
</x-filament::page>
