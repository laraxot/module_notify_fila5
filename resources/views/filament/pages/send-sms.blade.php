<?php

declare(strict_types=1);
?>
<x-filament-panels::page>
    <form wire:submit.prevent="sendSMS">
        <x-filament::section>
            <x-slot name="heading">
                {{ __('notify::send_sms.sections.page.title') }}
            </x-slot>

            <x-slot name="description">
                {{ __('notify::send_sms.sections.page.description') }}
            </x-slot>

            {{ $this->smsForm }}

            <x-slot name="footer">
                <div class="flex items-center justify-end gap-x-3">
                    <x-filament::loading-indicator class="h-5 w-5" wire:loading wire:target="sendSMS"/>
                    @foreach ($this->getSmsFormActions() as $action)
                        {{ $action }}
                    @endforeach
                </div>
            </x-slot>
        </x-filament::section>
    </form>
</x-filament-panels::page>
