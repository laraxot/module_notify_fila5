<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Notify\Models\Contact;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Allinea `contacts` allo schema del modello nei DB dove la tabella e'
 * nata dalla migrazione Quaeris (`2024_01_01_000002_create_contacts_table`,
 * schema email/mobile_phone) prima delle create Notify: `tableCreate()`
 * salta le tabelle esistenti e le create Notify non hanno mai aggiunto
 * `contact_type`/`value`, quindi form, filtro e ricerca di ContactResource
 * interrogano colonne assenti e il pannello si rompe (story 6261, rossi
 * PanelTablesRunQueriesTest/ResourceFormFieldsAreSavedTest su DB migrato).
 *
 * Solo aggiunte nullable con guardia hasColumn: dati esistenti intatti.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = Contact::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('model_type')) {
                $table->string('model_type')->nullable();
            }

            if (! $this->hasColumn('model_id')) {
                $table->uuid('model_id')->nullable();
            }

            if (! $this->hasColumn('contact_type')) {
                $table->string('contact_type')->nullable();
            }

            if (! $this->hasColumn('value')) {
                $table->string('value')->nullable();
            }

            if (! $this->hasColumn('user_id')) {
                $table->integer('user_id')->nullable();
            }

            if (! $this->hasColumn('verified_at')) {
                $table->timestamp('verified_at')->nullable();
            }
        });
    }
};
