<?php

declare(strict_types=1);

namespace Agenciafmd\Pages\Services;

final class PageService
{
    public static function make(): static
    {
        return resolve(self::class);
    }
}
