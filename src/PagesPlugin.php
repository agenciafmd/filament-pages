<?php

declare(strict_types=1);

namespace Agenciafmd\Pages;

use Agenciafmd\Pages\Resources\Pages\PageResource;
use Filament\Contracts\Plugin;
use Filament\Panel;

final class PagesPlugin implements Plugin
{
    public static function make(): static
    {
        return resolve(self::class);
    }

    public function getId(): string
    {
        return 'pages';
    }

    public function register(Panel $panel): void
    {
        $panel
            ->resources([
                PageResource::class,
            ]);
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
