<?php

declare(strict_types=1);

namespace Agenciafmd\Pages\Database\Factories;

use Agenciafmd\Pages\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/**
 * @extends Factory<Page>
 */
final class PageFactory extends Factory
{
    #[Override]
    protected $model = Page::class;

    #[Override]
    public function definition(): array
    {
        $name = fake()->unique()->sentence(3);
        $slug = str($name)->slug()->toString();

        return [
            'is_active' => fake()->boolean(),
            'name' => $name,
            'slug' => $slug,
            'description' => fake()->htmlParagraphs(),
        ];
    }
}
