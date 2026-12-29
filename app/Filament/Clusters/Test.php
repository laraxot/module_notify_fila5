<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters;

use Modules\Xot\Filament\Clusters\XotBaseCluster;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;

/**
 * Cluster di test per il modulo Notify.
 *
 * ⚠️ IMPORTANTE: Estende XotBaseCluster, MAI Filament\Clusters\Cluster direttamente!
 */
class Test extends XotBaseCluster
{
    use SuperAdminOnlyTrait;

    /** Il percorso in testata riprende la voce di menu: senza, compariva il nome della classe («Test»). */
    public static function getClusterBreadcrumb(): string
    {
        return static::getNavigationLabel();
    }
}
