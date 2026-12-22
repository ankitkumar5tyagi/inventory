<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('authenticated user can view and update their profile', function () {
    $user = User::factory()->create([
        'name' => 'Original Name',
        'email' => 'original@example.com',
    ]);

    $this->actingAs($user)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee('Profile settings');

    $this->actingAs($user)
        ->put(route('profile.update'), [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
        ->assertSessionHas('success');

    $user->refresh();

    expect($user->name)->toBe('Updated Name')
        ->and($user->email)->toBe('updated@example.com')
        ->and($user->password)->not->toBe('new-password');
});

test('remember me creates a remember token', function () {
    $user = User::factory()->create([
        'remember_token' => null,
    ]);

    $this->post(route('login.submit'), [
        'email' => $user->email,
        'password' => 'password',
        'remember' => 'on',
    ])
        ->assertRedirect('/');

    $this->assertAuthenticatedAs($user);

    expect($user->fresh()->remember_token)->not->toBeNull();
});

test('login without remember me does not create a remember token', function () {
    $user = User::factory()->create([
        'remember_token' => null,
    ]);

    $this->post(route('login.submit'), [
        'email' => $user->email,
        'password' => 'password',
    ])
        ->assertRedirect('/');

    $this->assertAuthenticatedAs($user);

    expect($user->fresh()->remember_token)->toBeNull();
});
