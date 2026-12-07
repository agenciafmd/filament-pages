<?php

declare(strict_types=1);

namespace Agenciafmd\Pages\Resources\Pages\Pages;

use Agenciafmd\Admix\Resources\Concerns\RedirectBack;
use Agenciafmd\Pages\Resources\Pages\PageResource;
use Filament\Resources\Pages\CreateRecord;
use Override;

final class CreatePage extends CreateRecord
{
    use RedirectBack;

    #[Override]
    protected static string $resource = PageResource::class;
}
