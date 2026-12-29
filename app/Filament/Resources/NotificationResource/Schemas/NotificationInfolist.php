<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotificationResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Filament\Support\Enums\FontFamily;
use Modules\Notify\Models\Notification;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

use function Safe\json_encode;

class NotificationInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        // Solo le colonne della tabella `notifications`: messaggio, canali e stato sono dentro `data`
        return [
            'title' => TextEntry::make('data.title'),
            'type' => TextEntry::make('type')
                ->formatStateUsing(static fn (string $state): string => class_basename($state)),
            'body' => TextEntry::make('data.body')
                ->columnSpanFull(),
            'read_at' => TextEntry::make('read_at')
                ->dateTime(),
            'created_at' => TextEntry::make('created_at')
                ->dateTime(),
            'updated_at' => TextEntry::make('updated_at')
                ->dateTime(),
            'notifiable_type' => TextEntry::make('notifiable_type')
                ->formatStateUsing(static fn (string $state): string => class_basename($state)),
            'notifiable_id' => TextEntry::make('notifiable_id'),
            'id' => TextEntry::make('id'),
            // Il contenuto completo com'e' salvato: ogni notifica ha chiavi proprie.
            'data' => TextEntry::make('data')
                ->state(static fn (Notification $record): string => json_encode($record->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
                ->fontFamily(FontFamily::Mono)
                ->columnSpanFull(),
        ];
    }
}
