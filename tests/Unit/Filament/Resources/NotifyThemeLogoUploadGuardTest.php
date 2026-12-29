<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Filament\Resources;

use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Modules\Notify\Filament\Resources\NotifyThemeResource\Schemas\NotifyThemeForm;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/**
 * Audit backoffice 2026-12-25: il logo del tema va sul disco pubblico
 * `uploads` (public_path/uploads/photos). Senza tipi accettati, senza limite
 * e con preserveFilenames() un upload poteva essere un file eseguibile o un
 * SVG attivo col nome scelto dal client, servito dallo stesso dominio.
 */
test('notify theme logo upload accepts only bounded raster images', function (): void {
    $schema = TestCase::flattenSections(app(NotifyThemeForm::class)->getFormSchema());
    $logo = $schema['logo_src'] ?? null;

    Assert::assertInstanceOf(SpatieMediaLibraryFileUpload::class, $logo);
    Assert::assertSame(
        ['image/png', 'image/jpeg', 'image/gif', 'image/webp'],
        $logo->getAcceptedFileTypes(),
    );
    Assert::assertSame(2048, $logo->getMaxSize());
});
