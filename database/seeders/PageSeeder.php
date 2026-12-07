<?php

declare(strict_types=1);

namespace Agenciafmd\Pages\Database\Seeders;

use Agenciafmd\Pages\Database\Factories\PageFactory;
use Agenciafmd\Pages\Models\Page;
use Illuminate\Database\Seeder;

final class PageSeeder extends Seeder
{
    public function run(): void
    {
        Page::query()
            ->truncate();

        collect([
            'Política de privacidade',
            'Canal de privacidade',
            'Regulamento',
            'Termos de uso',
        ])->each(fn (string $name): Page => PageFactory::new()
            ->create([
                'is_active' => true,
                'name' => $name,
                'slug' => str($name)->slug()->toString(),
            ]));
    }
}
