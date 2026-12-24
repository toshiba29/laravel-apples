<?php

use App\Models\Apple;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;

it('deletes rotten apples and keeps fresh or unfallen apples', function () {
    $this->travelTo('2026-12-24 12:00:00');

    $rottenApple = Apple::unguarded(fn () => Apple::create([
        'color' => 'red',
        'grow_up' => now()->subDay(),
        'fall' => now()->subHours(6),
        'eat_percent' => 0,
    ]));
    $freshApple = Apple::unguarded(fn () => Apple::create([
        'color' => 'green',
        'grow_up' => now()->subDay(),
        'fall' => now()->subHours(2),
        'eat_percent' => 0,
    ]));
    $unfallenApple = Apple::unguarded(fn () => Apple::create([
        'color' => 'yellow',
        'grow_up' => now()->subDay(),
        'fall' => null,
        'eat_percent' => 0,
    ]));

    $this->artisan('app:delete-rotten-apples')->assertSuccessful();

    $this->assertModelMissing($rottenApple);
    $this->assertModelExists($freshApple);
    $this->assertModelExists($unfallenApple);
});

it('schedules rotten apple cleanup once per hour', function () {
    $event = collect(app(Schedule::class)->events())
        ->first(fn (Event $event): bool => str_contains($event->command ?? '', 'app:delete-rotten-apples'));

    expect($event)->not->toBeNull();
    expect($event->expression)->toBe('0 * * * *');
});
