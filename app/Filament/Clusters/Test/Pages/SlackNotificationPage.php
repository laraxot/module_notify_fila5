<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Modules\Notify\Filament\Clusters\Test;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;

<<<<<<< HEAD
=======
/**
 * Legacy-compatible Slack test page.
 *
 * @see ../../../../../docs/notification_channels_implementation.md
 */

>>>>>>> laraxot/dev
class SlackNotificationPage extends XotBasePage
{
    use SuperAdminOnlyTrait;

<<<<<<< HEAD
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-paper-airplane';
=======
>>>>>>> laraxot/dev

    protected static ?string $cluster = Test::class;
}
