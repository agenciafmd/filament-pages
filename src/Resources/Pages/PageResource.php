<?php

declare(strict_types=1);

namespace Agenciafmd\Pages\Resources\Pages;

use Agenciafmd\Pages\Models\Page;
use Agenciafmd\Pages\Resources\Pages\Pages\CreatePage;
use Agenciafmd\Pages\Resources\Pages\Pages\EditPage;
use Agenciafmd\Pages\Resources\Pages\Pages\ListPages;
use Agenciafmd\Pages\Resources\Pages\Schemas\PageForm;
use Agenciafmd\Pages\Resources\Pages\Tables\PagesTable;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Override;
use Tapp\FilamentAuditing\RelationManagers\AuditsRelationManager;

final class PageResource extends Resource
{
    #[Override]
    protected static ?string $model = Page::class;

    #[Override]
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    #[Override]
    protected static ?string $recordTitleAttribute = 'name';

    #[Override]
    public static function getModelLabel(): string
    {
        return __('Page');
    }

    #[Override]
    public static function getPluralModelLabel(): string
    {
        return __('Pages');
    }

    #[Override]
    public static function getNavigationSort(): int
    {
        return config()->integer('filament-pages.navigation_sort');
    }

    #[Override]
    public static function getNavigationGroup(): ?string
    {
        $navigationGroup = config('filament-pages.navigation_group');

        return is_string($navigationGroup) ? $navigationGroup : null;
    }

    #[Override]
    public static function form(Schema $schema): Schema
    {
        return PageForm::configure($schema);
    }

    #[Override]
    public static function table(Table $table): Table
    {
        return PagesTable::configure($table);
    }

    #[Override]
    public static function getRelations(): array
    {
        return [
            AuditsRelationManager::class,
        ];
    }

    #[Override]
    public static function getPages(): array
    {
        return [
            'index' => ListPages::route('/'),
            'create' => CreatePage::route('/create'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }

    #[Override]
    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
