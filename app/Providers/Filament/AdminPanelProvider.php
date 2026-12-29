<?php

declare(strict_types=1);

namespace Modules\Notify\Providers\Filament;

use Filament\Panel;
use LaraZeus\SpatieTranslatable\SpatieTranslatablePlugin;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Providers\Filament\XotBasePanelProvider;

class AdminPanelProvider extends XotBasePanelProvider
{
    protected string $module = 'Notify';

    public function panel(Panel $panel): Panel
    {
        $panel = parent::panel($panel);

        // Richiesto da MailTemplateResource (estende LangBaseResource → pagine
        // LangBaseListRecords/LangBaseEditRecord). Il pacchetto ufficiale
        // lara-zeus/spatie-translatable 2.0.1 supporta Filament 5 — il vecchio
        // commento "compatibilità Filament 4.x" non è più valido. Stesso pattern
        // di Modules\Lang\Providers\Filament\LangBasePanelProvider.
        $panel->plugins([
            SpatieTranslatablePlugin::make()->defaultLocales(['en', 'it']),
        ]);

        // Campanella nativa del pannello, come Quaeris e /admin: trigger in
        // topbar standard invece di render hook + trigger custom nel menu
        // utente (posizione diversa da ogni altro pannello, audit 2026-12-26).
        // Resta governata dalla bandiera XotData, spenta di partenza.
        if (! XotData::make()->disable_database_notifications) {
            $panel->databaseNotifications()
                ->databaseNotificationsPollingInterval('60s');
        }

        return $panel;
    }
}
