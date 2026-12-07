<?php

declare(strict_types=1);

namespace Agenciafmd\Pages\Models;

use Agenciafmd\Admix\Traits\WithScopes;
use Agenciafmd\Pages\Database\Factories\PageFactory;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Override;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

#[UseFactory(PageFactory::class)]
final class Page extends Model implements AuditableContract
{
    use Auditable;

    /** @use HasFactory<PageFactory> */
    use HasFactory;

    use Prunable;
    use SoftDeletes;
    use WithScopes;

    /**
     * @var array<string, 'asc'|'desc'>
     */
    protected array $defaultSort = [
        'is_active' => 'desc',
        'name' => 'asc',
    ];

    /**
     * @return Builder<self>
     */
    public function prunable(): Builder
    {
        return self::query()
            ->where('deleted_at', '<=', today()->subDays(30));
    }

    /**
     * Sem descrição, usa um parágrafo vazio: o renderer do Filament quebra com `null` ou string vazia.
     *
     * @return Attribute<RichContentRenderer, never>
     */
    protected function frontDescription(): Attribute
    {
        return Attribute::make(
            get: static function (mixed $value, array $attributes): RichContentRenderer {
                $description = $attributes['description'] ?? null;

                return RichContentRenderer::make(is_string($description) && $description !== '' ? $description : '<p></p>');
            },
        );
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
