<?php

declare(strict_types=1);

namespace Agenciafmd\Pages\Resources\Pages\Pages;

use Agenciafmd\Admix\Resources\Concerns\RedirectBack;
use Agenciafmd\Pages\Models\Page;
use Agenciafmd\Pages\Resources\Pages\PageResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;
use Override;

final class EditPage extends EditRecord
{
    use RedirectBack;

    #[Override]
    protected static string $resource = PageResource::class;

    /**
     * @var array<int, string>
     */
    #[Override]
    protected $listeners = [
        'auditRestored',
    ];

    #[Override]
    public function getRelationManagers(): array
    {
        $record = $this->getRecord();

        if ($record instanceof Page && $record->trashed()) {
            return [];
        }

        return parent::getRelationManagers();
    }

    public function auditRestored(): void
    {
        $this->fillForm();
    }

    #[Override]
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
