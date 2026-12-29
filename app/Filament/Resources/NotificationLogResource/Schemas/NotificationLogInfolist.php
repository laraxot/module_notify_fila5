<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotificationLogResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Illuminate\Support\HtmlString;
use Modules\Notify\Enums\ChannelEnum;
use Modules\Notify\Models\NotificationLog;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

class NotificationLogInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'channel' => TextEntry::make('channel')
                ->badge()
                ->formatStateUsing(fn (string $state): string => ChannelEnum::labelFor($state)),
            // `status` e' castato a NotificationLogStatusEnum: Filament ricava label/colore/icona dall'enum.
            'status' => TextEntry::make('status')->badge(),
            'notifiable_type' => TextEntry::make('notifiable_type')
                ->formatStateUsing(static fn (string $state): string => class_basename($state)),
            'notifiable_id' => TextEntry::make('notifiable_id'),
            'status_message' => TextEntry::make('status_message'),
            'data' => TextEntry::make('data')
                ->state(fn (NotificationLog $record): ?string => $this->formatJsonState($record->data))
                ->formatStateUsing(static fn (string $state): HtmlString => new HtmlString('<span style="white-space: pre-wrap">'.e($state).'</span>'))
                ->columnSpanFull(),
            'metadata' => TextEntry::make('metadata')
                ->state(fn (NotificationLog $record): ?string => $this->formatJsonState($record->metadata))
                ->formatStateUsing(static fn (string $state): HtmlString => new HtmlString('<span style="white-space: pre-wrap">'.e($state).'</span>'))
                ->columnSpanFull(),
            'tenant_id' => TextEntry::make('tenant_id'),
            'sent_at' => TextEntry::make('sent_at')->dateTime(),
            'delivered_at' => TextEntry::make('delivered_at')->dateTime(),
            'failed_at' => TextEntry::make('failed_at')->dateTime(),
            'opened_at' => TextEntry::make('opened_at')->dateTime(),
            'clicked_at' => TextEntry::make('clicked_at')->dateTime(),
            'created_at' => TextEntry::make('created_at')->dateTime(),
            'id' => TextEntry::make('id'),
        ];
    }

    /**
     * Il JSON intero come testo: dato un array, Filament stampa solo i valori separati da virgola e le chiavi si perdono.
     *
     * @param  array<array-key, mixed>|null  $state
     */
    private function formatJsonState(?array $state): ?string
    {
        if ($state === null || $state === []) {
            return null;
        }

        return json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }
}
