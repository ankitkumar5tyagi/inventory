<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the first registered account becomes admin and public registration then closes', function () {
    $this->get(route('register'))->assertOk();

    $this->post(route('register.submit'), [
        'name' => 'First Admin',
        'email' => 'admin@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect('/');

    $admin = User::where('email', 'admin@example.com')->firstOrFail();
    expect($admin->is_admin)->toBeTrue();

    $this->get(route('logout'))->assertRedirect('/');
    $this->get(route('register'))->assertNotFound();
    $this->post(route('register.submit'), [
        'name' => 'Unexpected User',
        'email' => 'unexpected@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertNotFound();
});

test('admins can create users with selected permissions and protected routes enforce them', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)->post(route('users.store'), [
        'name' => 'Stock Clerk',
        'email' => 'clerk@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'is_active' => '1',
        'is_admin' => '0',
        'permissions' => ['items.create'],
    ])->assertRedirect(route('users.index'));

    $clerk = User::where('email', 'clerk@example.com')->firstOrFail();
    expect($clerk->permissions)->toContain('items.view')
        ->and($clerk->permissions)->toContain('items.create')
        ->and($clerk->permissions)->toContain('categories.view')
        ->and($clerk->permissions)->toContain('parties.view');

    $this->actingAs($admin)->get(route('users.index'))->assertOk()->assertSee('Stock Clerk');
    $this->actingAs($admin)->get(route('users.edit', $clerk))->assertOk()->assertSee('Items');

    $this->actingAs($clerk)
        ->get(route('item.index'))
        ->assertOk();
    $this->actingAs($clerk)
        ->get(route('item.create'))
        ->assertOk()
        ->assertDontSee('data-quick-create-entity="uom"', false);
    $this->actingAs($clerk)->get(route('category.index'))->assertOk();
    $this->actingAs($clerk)->get(route('users.index'))->assertForbidden();
});

test('project-group-only users can open the groups screen without project access', function () {
    $user = User::factory()->create([
        'is_admin' => false,
        'permissions' => ['project_groups.view'],
    ]);

    $this->actingAs($user)->get(route('projectGroup.index'))->assertOk();
    $this->actingAs($user)->get(route('project.index'))->assertForbidden();
});

test('view permission alone does not grant create and quick create checks create rights', function () {
    $user = User::factory()->create([
        'is_admin' => false,
        'permissions' => ['items.view'],
    ]);

    $this->actingAs($user)->get(route('item.index'))->assertOk();
    $this->actingAs($user)->get(route('item.create'))->assertForbidden();
    $this->actingAs($user)->get(route('quickCreate.config', ['entity' => 'item']))->assertForbidden();
});

test('only administrators can load user options for voucher attribution', function () {
    $admin = User::factory()->create(['name' => 'User Admin']);
    $user = User::factory()->create([
        'is_admin' => false,
        'permissions' => ['voucher_entries.view'],
    ]);

    $this->actingAs($admin)
        ->getJson(route('users.options'))
        ->assertOk()
        ->assertJsonFragment(['id' => $admin->id, 'name' => 'User Admin']);

    $this->actingAs($user)->getJson(route('users.options'))->assertForbidden();
});

test('disabled users cannot log in or continue an existing session', function () {
    $user = User::factory()->create([
        'is_admin' => false,
        'is_active' => false,
        'permissions' => ['items.view'],
    ]);

    $this->post(route('login.submit'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect();

    $this->assertGuest();

    $this->actingAs($user)->get(route('profile.edit'))->assertRedirect(route('login'));
    $this->assertGuest();
});

test('an administrator cannot deactivate their own account', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)->put(route('users.update', $admin), [
        'name' => 'Admin',
        'email' => $admin->email,
        'is_admin' => '0',
        'is_active' => '0',
    ])->assertSessionHasErrors('is_admin');

    expect($admin->fresh()->is_admin)->toBeTrue()
        ->and($admin->fresh()->is_active)->toBeTrue();
});
