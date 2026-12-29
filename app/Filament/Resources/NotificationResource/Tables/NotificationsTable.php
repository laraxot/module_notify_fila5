<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotificationResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Modules\Notify\Filament\Resources\NotificationResource;
use Modules\Notify\Models\Notification;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

/**
 * @see Modules/Notify/docs/admin-panel-pages.md
 */
class NotificationsTable extends XotBaseResourceTable
{
    /**
     * @var class-string<Notification>
     */
    protected static string $model = Notification::class;

    public function getTableFilters(): array
    {
        return [
            'read' => Filter::make('is_read')
                ->query(fn (Builder $query): Builder => $query->where('read_at', '!=', null))
                ->label(__('notify::notifications.filters.read.label')),
            'unread' => Filter::make('is_unread')
                ->query(fn (Builder $query): Builder => $query->whereNull('read_at'))
                ->label(__('notify::notifications.filters.unread.label')),
            // `type` e' il nome della classe della notifica: le voci info/success/warning/error non trovavano mai niente.
            'type' => SelectFilter::make('type')
                ->label(__('notify::notifications.filters.type.label'))
                ->options(static fn (): array => NotificationResource::getEloquentQuery()->distinct()->orderBy('type')->pluck('type', 'type')
                    ->map(static fn (mixed $type): string => class_basename(is_string($type) ? $type : ''))->all())
                ->multiple()];
    }

    /**
     * @return array<string, Column>
     *
     * @see Modules/Notify/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'title' => TextColumn::make('data.title')->wrap(),
            'type' => TextColumn::make('type')->searchable()->sortable()->badge()->color('gray')
                ->formatStateUsing(static fn (string $state): string => class_basename($state)),
            'notifiable_type' => TextColumn::make('notifiable_type')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'notifiable_id' => TextColumn::make('notifiable_id')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'read_at' => TextColumn::make('read_at')->dateTime()->sortable(),
            'created_at' => TextColumn::make('created_at')->toggleable()->dateTime()->sortable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('notify::notifications.table.empty_heading'))
            ->emptyStateDescription(__('notify::notifications.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
