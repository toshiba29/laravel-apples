<?php

use App\Models\Apple;

describe('eating apples', function () {
    it('does not eat an apple that has not fallen', function () {
        $apple = Apple::unguarded(fn () => Apple::create([
            'color' => 'red',
            'grow_up' => now()->subDay(),
            'fall' => null,
            'eat_percent' => 0,
        ]));

        $response = $this->postJson(route('apples.eat', ['id' => $apple->id]), [
            'eat_percent' => 100,
        ]);

        $response->assertOk()->assertJsonPath('status', 'error');
        $this->assertModelExists($apple);
    });

    it('does not eat a rotten apple completely', function () {
        $apple = Apple::unguarded(fn () => Apple::create([
            'color' => 'green',
            'grow_up' => now()->subDay(),
            'fall' => now()->subHours(6),
            'eat_percent' => 0,
        ]));

        $response = $this->postJson(route('apples.eat', ['id' => $apple->id]), [
            'eat_percent' => 100,
        ]);

        $response->assertOk()->assertJsonPath('status', 'error');
        $this->assertModelExists($apple);
    });

    it('allows eating a fresh fallen apple', function () {
        $apple = Apple::unguarded(fn () => Apple::create([
            'color' => 'yellow',
            'grow_up' => now()->subDay(),
            'fall' => now()->subMinutes(20),
            'eat_percent' => 0,
        ]));

        $response = $this->postJson(route('apples.eat', ['id' => $apple->id]), [
            'eat_percent' => 25,
        ]);

        $response->assertOk()->assertJsonPath('status', 'success');
        $this->assertDatabaseHas('apples', [
            'id' => $apple->id,
            'eat_percent' => 25,
        ]);
    });

    it('deletes a fresh fallen apple when it is eaten completely', function () {
        $apple = Apple::unguarded(fn () => Apple::create([
            'color' => 'red',
            'grow_up' => now()->subDay(),
            'fall' => now()->subMinutes(20),
            'eat_percent' => 0,
        ]));

        $response = $this->postJson(route('apples.eat', ['id' => $apple->id]), [
            'eat_percent' => 100,
        ]);

        $response->assertOk()->assertJsonPath('status', 'success');
        $this->assertModelMissing($apple);
    });

    it('rejects a negative bite without changing the apple', function () {
        $apple = Apple::unguarded(fn () => Apple::create([
            'color' => 'red',
            'grow_up' => now()->subDay(),
            'fall' => now()->subMinutes(20),
            'eat_percent' => 25,
        ]));

        $response = $this->postJson(route('apples.eat', ['id' => $apple->id]), [
            'eat_percent' => -10,
        ]);

        $response->assertUnprocessable()->assertJsonValidationErrors('eat_percent');
        $this->assertDatabaseHas('apples', [
            'id' => $apple->id,
            'eat_percent' => 25,
        ]);
    });

    it('returns not found when the apple does not exist', function () {
        $response = $this->postJson(route('apples.eat', ['id' => 999999]), [
            'eat_percent' => 10,
        ]);

        $response->assertNotFound();
    });
});

describe('tree actions', function () {
    it('renders forms for the state-changing tree actions', function () {
        $response = $this->get(route('apples.index'));

        $response->assertOk()
            ->assertSee(route('apples.create'), false)
            ->assertSee(route('apples.fall'), false)
            ->assertSee(route('apples.delete'), false)
            ->assertSee('name="_method" value="DELETE"', false);
    });

    it('creates exactly the selected number of apples without exceeding the maximum', function () {
        mt_srand(17);

        try {
            $response = $this->post(route('apples.create'));

            $response->assertRedirect(route('apples.index', ['page' => 1]));
            expect(Apple::query()->count())->toBe(10);
        } finally {
            mt_srand();
        }
    });

    it('falls an apple after a POST shake request', function () {
        $apple = Apple::unguarded(fn () => Apple::create([
            'color' => 'green',
            'grow_up' => now()->subDay(),
            'fall' => null,
            'eat_percent' => 0,
        ]));

        $response = $this->post(route('apples.fall'));

        $response->assertRedirect(route('apples.index', ['page' => 1]));
        expect($apple->refresh()->fall)->not->toBeNull();
    });

    it('rejects GET requests for state-changing tree actions', function () {
        $this->get(route('apples.create'))->assertMethodNotAllowed();
        $this->get(route('apples.fall'))->assertMethodNotAllowed();
        $this->get(route('apples.delete'))->assertMethodNotAllowed();
    });

    it('removes apples exactly when they reach the spoilage threshold', function () {
        $this->travelTo('2026-12-24 12:00:00');
        $apple = Apple::unguarded(fn () => Apple::create([
            'color' => 'yellow',
            'grow_up' => now()->subDay(),
            'fall' => now()->subHours(5),
            'eat_percent' => 0,
        ]));

        expect($apple->checkIfBed($apple->id))->toBeTrue();

        $response = $this->delete(route('apples.delete'));

        $response->assertRedirect(route('apples.index'));
        $this->assertModelMissing($apple);
    });
});
