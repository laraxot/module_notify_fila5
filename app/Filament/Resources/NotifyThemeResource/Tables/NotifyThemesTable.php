<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotifyThemeResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Modules\Notify\Filament\Resources\NotifyThemeResource;
use Modules\Notify\Models\NotifyTheme;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class NotifyThemesTable extends XotBaseResourceTable
{
    /**
     * @var class-string<NotifyTheme>
     */
    protected static string $model = NotifyTheme::class;

    public function getTableFilters(): array
    {
        return [
            'lang' => SelectFilter::make('lang')->label(__('notify::notify_themes.filters.lang.label'))->options(
                fn (): array => NotifyThemeResource::fieldOptions('lang'),
            ),
            'post_type' => SelectFilter::make('post_type')->label(__('notify::notify_themes.filters.post_type.label'))->options(
                fn (): array => NotifyThemeResource::fieldOptions('post_type'),
            ),
            'type' => SelectFilter::make('type')->label(__('notify::notify_themes.filters.type.label'))->options(
                fn (): array => NotifyThemeResource::fieldOptions('type'),
            )];
    }

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'subject' => TextColumn::make('subject')->searchable()->sortable()->wrap(),
            'type' => TextColumn::make('type')->sortable()->badge()->color('gray')
                ->formatStateUsing(static fn (string $state): string => NotifyThemeResource::fieldOptions('type')[$state] ?? $state),
            'lang' => TextColumn::make('lang')->sortable()
                ->formatStateUsing(static fn (string $state): string => NotifyThemeResource::fieldOptions('lang')[$state] ?? $state),
            'post_type' => TextColumn::make('post_type')->sortable()
                ->formatStateUsing(static fn (string $state): string => NotifyThemeResource::fieldOptions('post_type')[$state] ?? $state),
            'post_id' => TextColumn::make('post_id')->sortable()->toggleable(isToggledHiddenByDefault: true),
            'logo_src' => TextColumn::make('logo_src')->sortable()->toggleable(isToggledHiddenByDefault: true),
            'theme' => TextColumn::make('theme')->searchable()->sortable(),
            'from_email' => TextColumn::make('from_email')->searchable()->sortable(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->sortable()->toggleable(isToggledHiddenByDefault: true)];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('notify::notify_themes.table.empty_heading'))
            ->emptyStateDescription(__('notify::notify_themes.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
