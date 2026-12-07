<?php

declare(strict_types=1);

namespace Agenciafmd\Pages\Providers;

use Agenciafmd\Pages\Models\Page;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;

final class CommandServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->commands([
            //
        ]);

        $this->app->booted(function (): void {
            $schedule = $this->app->make(Schedule::class);
            $minutes = config()->string('filament-admix.schedule.minutes', '00');

            $schedule->command('model:prune', [
                '--model' => [
                    Page::class,
                ],
            ])->dailyAt("03:{$minutes}");
        });
    }
}
