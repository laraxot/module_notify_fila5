<?php

declare(strict_types=1);

namespace Modules\Notify\Models;

use Illuminate\Database\Eloquent\Builder;

/**
 * @property string $id
 * @property string|null $name
 * @property string|null $slug
 * @property string|null $description
 * @property string|null $category
 * @property bool $is_active
 * @property array<string, mixed>|null $channels
 * @property array<string, mixed>|null $settings
 * @property string|null $template
 *
 * @method static Builder<static>|NotificationType newModelQuery()
 * @method static Builder<static>|NotificationType newQuery()
 * @method static Builder<static>|NotificationType query()
 *
 * @mixin \Eloquent
 */
class NotificationType extends BaseModel
{
    /** @var list<string> */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'category',
        'is_active',
        'channels',
        'settings',
        'template'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'is_active' => 'boolean',
            'channels' => 'array',
            'settings' => 'array',
        ]);
    }
}
