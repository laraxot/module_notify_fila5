<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Filament\Resources;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Modules\Lang\Filament\Resources\Pages\LangBaseEditRecord;
use Modules\Notify\Enums\ChannelEnum;
use Modules\Notify\Filament\Resources\NotificationLogResource\Schemas\NotificationLogForm;
use Modules\Notify\Filament\Resources\NotificationTemplateResource\Pages\EditNotificationTemplate;
use Modules\Notify\Filament\Resources\NotificationTemplateResource\Schemas\NotificationTemplateForm;
use Modules\Notify\Filament\Resources\NotifyThemeResource\Schemas\NotifyThemeForm;
use Modules\Notify\Models\Notification;
use Modules\Notify\Models\NotificationTemplate;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\class_parents;

uses(TestCase::class);

// Una notifica salvata con id vuoto mandava in errore 500 tutto l'elenco: la rotta del dettaglio non si compone.
test('notifiche e modelli di notifica ricevono sempre un id di testo', function (): void {
    foreach ([new Notification, new NotificationTemplate] as $model) {
        Assert::assertTrue($model->usesUniqueIds());
        Assert::assertSame('string', $model->getKeyType());
        Assert::assertFalse($model->getIncrementing());

        $model->setUniqueIds();
        Assert::assertNotEmpty($model->getKey());
    }
});

// Oggetto e corpo sono tradotti: la pagina semplice mostrava «[object Object]».
test('la modifica del modello di notifica lavora su una lingua alla volta', function (): void {
    Assert::assertContains(LangBaseEditRecord::class, class_parents(EditNotificationTemplate::class));
});

test('il form del modello chiede codice e canali, obbligatori nel database', function (): void {
    $fields = TestCase::flattenSections(app(NotificationTemplateForm::class)->getFormSchema());

    Assert::assertArrayHasKey('code', $fields);
    Assert::assertInstanceOf(Select::class, $fields['channels']);
    Assert::assertSame(['mail', 'database', 'sms'], array_keys($fields['channels']->getOptions()));
    Assert::assertInstanceOf(Textarea::class, $fields['preview_data']);
    Assert::assertSame([], (new NotificationTemplate)->variables);
});

test('i form lunghi sono divisi in sezioni con una descrizione', function (): void {
    foreach ([new NotificationLogForm, new NotificationTemplateForm, new NotifyThemeForm] as $form) {
        foreach ($form->getFormSchema() as $section) {
            Assert::assertInstanceOf(Section::class, $section);
            $description = $section->getDescription();
            Assert::assertIsString($description);
            Assert::assertStringNotContainsString('::', $description);
        }
    }
});

test('un canale sconosciuto nel registro invii non da errore', function (): void {
    Assert::assertSame('canale-vecchio', ChannelEnum::labelFor('canale-vecchio'));
    Assert::assertSame(ChannelEnum::Mail->getLabel(), ChannelEnum::labelFor('mail'));
});

// La vista vuota del modulo vinceva su quella di base e nascondeva il form delle impostazioni.
test('la pagina impostazioni usa la vista di base', function (): void {
    Assert::assertFileDoesNotExist(module_path('Notify', 'resources/views/filament/pages/setting.blade.php'));
});
