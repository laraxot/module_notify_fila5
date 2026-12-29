<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotificationLogResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Modules\Notify\Enums\ChannelEnum;
use Modules\Notify\Enums\NotificationLogStatusEnum;
use Modules\Notify\Models\NotificationLog;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class NotificationLogsTable extends XotBaseResourceTable
{
    /**
     * @var class-string<NotificationLog>
     */
    protected static string $model = NotificationLog::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'channel' => TextColumn::make('channel')->searchable()->sortable()->badge()
                ->formatStateUsing(static fn (string $state): string => ChannelEnum::labelFor($state)),
            'status' => TextColumn::make('status')->searchable()->sortable()->badge(),
            'notifiable_type' => TextColumn::make('notifiable_type')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'status_message' => TextColumn::make('status_message')->searchable()->wrap()->limit(100),
            // Il destinatario puo' essere di qualunque tipo e non ha un nome comune: si mostra l'inizio dell'identificativo.
            'notifiable_id' => TextColumn::make('notifiable_id')->searchable()->sortable()->limit(8)
                ->tooltip(static fn (NotificationLog $record): string => $record->notifiable_id),
            'sent_at' => TextColumn::make('sent_at')->dateTime()->sortable(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('notify::notification_logs.table.empty_heading'))
            ->emptyStateDescription(__('notify::notification_logs.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * @return array<string, BaseFilter>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'channel' => SelectFilter::make('channel')
                ->label(__('notify::notification_logs.filters.channel.label'))
                ->options(static fn (): array => NotificationLog::query()->distinct()->whereNotNull('channel')->orderBy('channel')->pluck('channel', 'channel')
                    ->map(static fn (mixed $channel): string => ChannelEnum::labelFor(is_string($channel) ? $channel : ''))->all())
                ->multiple(),
            'status' => SelectFilter::make('status')
                ->label(__('notify::notification_logs.filters.status.label'))
                ->options(NotificationLogStatusEnum::class)
                ->multiple(),
        ];
    }
}
