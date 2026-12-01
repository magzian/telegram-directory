<?php

use App\Models\User;

test('administrators can invite Google users and assign roles', function () {
    $administrator = User::factory()->create(['role' => 'admin']);

    $this->actingAs($administrator)->post(route('admin.users.store'), [
        'name' => 'Directory Socials',
        'email' => 'socials@example.test',
        'role' => 'socials',
    ])->assertRedirect(route('admin.users.index'));

    $this->assertDatabaseHas('users', [
        'email' => 'socials@example.test',
        'role' => 'socials',
    ]);
});

test('non-administrators cannot manage user access', function () {
    $viewer = User::factory()->create(['role' => 'viewer']);

    $this->actingAs($viewer)->get(route('admin.users.index'))->assertForbidden();
});
