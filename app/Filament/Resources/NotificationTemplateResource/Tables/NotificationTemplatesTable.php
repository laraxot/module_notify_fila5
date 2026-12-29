<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotificationTemplateResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Modules\Notify\Enums\NotificationTypeEnum;
use Modules\Notify\Models\NotificationTemplate;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class NotificationTemplatesTable extends XotBaseResourceTable
{
    /**
     * @var class-string<NotificationTemplate>
     */
    protected static string $model = NotificationTemplate::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'code' => TextColumn::make('code')->searchable()->sortable(),
            'type' => TextColumn::make('type')->searchable()->sortable()->badge(),
            'category' => TextColumn::make('category')->searchable()->sortable(),
            'is_active' => IconColumn::make('is_active')->boolean()->sortable(),
            'version' => TextColumn::make('version')->sortable(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->sortable()->toggleable(isToggledHiddenByDefault: true)];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('notify::notification_templates.table.empty_heading'))
            ->emptyStateDescription(__('notify::notification_templates.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * @return array<string, BaseFilter>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'type' => SelectFilter::make('type')
                ->label(__('notify::notification_templates.filters.type.label'))
                ->options(NotificationTypeEnum::class)
                ->multiple(),
            'category' => SelectFilter::make('category')
                ->label(__('notify::notification_templates.filters.category.label'))
                ->options(static fn (): array => NotificationTemplate::query()->distinct()->whereNotNull('category')->orderBy('category')->pluck('category', 'category')->toArray())
                ->multiple(),
            'is_active' => TernaryFilter::make('is_active')
                ->label(__('notify::notification_templates.filters.is_active.label')),
        ];
    }
}
