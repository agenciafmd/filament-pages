<?php

declare(strict_types=1);

namespace Agenciafmd\Pages\Resources\Pages\Pages;

use Agenciafmd\Pages\Resources\Pages\PageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Override;

final class ListPages extends ListRecords
{
    #[Override]
    protected static string $resource = PageResource::class;

    #[Override]
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
