<?php

declare(strict_types=1);

namespace Agenciafmd\Pages\Tests\Feature\Seeders;

use Agenciafmd\Pages\Database\Seeders\PageSeeder;
use Agenciafmd\Pages\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

use function Pest\Laravel\seed;

uses(TestCase::class, RefreshDatabase::class);

it('seeds the default institutional pages', function (): void {
    seed(PageSeeder::class);

    expect(Page::query()->pluck('slug')->sort()->values()->all())->toBe([
        'canal-de-privacidade',
        'politica-de-privacidade',
        'regulamento',
        'termos-de-uso',
    ]);
});
