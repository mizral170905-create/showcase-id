<?php

use App\Models\User;
use App\Models\Work;

test('authenticated users can comment on a published work', function () {
    $work = Work::factory()->create();
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from(route('works.show', $work))
        ->post(route('works.comments.store', $work), [
            'body' => 'Karya yang keren!',
        ]);

    $response->assertRedirect(route('works.show', $work));

    $this->assertDatabaseHas('comments', [
        'work_id' => $work->id,
        'user_id' => $user->id,
        'body' => 'Karya yang keren!',
    ]);
});

test('guests are redirected when trying to comment', function () {
    $work = Work::factory()->create();

    $response = $this->post(route('works.comments.store', $work), [
        'body' => 'Halo',
    ]);

    $response->assertRedirect(route('login'));
    $this->assertDatabaseCount('comments', 0);
});
