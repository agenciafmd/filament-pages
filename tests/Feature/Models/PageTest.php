<?php

declare(strict_types=1);

namespace Agenciafmd\Pages\Tests\Feature\Models;

use Agenciafmd\Pages\Database\Factories\PageFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('renders an empty paragraph when the page has no description', function (): void {
    $page = PageFactory::new()->make(['description' => null]);

    expect($page->front_description->toHtml())->toBe('<p></p>');
});
