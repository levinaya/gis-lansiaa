<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);


// ======================
// REGISTER TEST
// ======================

it('can register user successfully', function () {

    $response = $this->post('/register', [
        'name' => 'Vina',
        'email' => 'vina@gmail.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertStatus(302);

    $this->assertDatabaseHas('users', [
        'email' => 'vina@gmail.com',
    ]);
});


it('fails register when validation error', function () {

    $response = $this->post('/register', []);

    $response->assertStatus(302);

    $response->assertSessionHasErrors([
        'name',
        'email',
        'password'
    ]);
});


it('fails register when email already exists', function () {

    User::factory()->create([
        'email' => 'vina@gmail.com'
    ]);

    $response = $this->post('/register', [
        'name' => 'Vina',
        'email' => 'vina@gmail.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertStatus(302);

    $response->assertSessionHasErrors([
        'email'
    ]);
});


it('stores password as hashed', function () {

    $this->post('/register', [
        'name' => 'Vina',
        'email' => 'vina@gmail.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $user = User::first();

    expect(Hash::check(
        'password123',
        $user->password
    ))->toBeTrue();
});



// ======================
// LOGIN TEST
// ======================

it('can login successfully', function () {

    $user = User::factory()->create([
        'password' => bcrypt('password123')
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password123',
    ]);

    $response->assertStatus(302);
});


it('fails login with wrong password', function () {

    $user = User::factory()->create([
        'password' => bcrypt('password123')
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrongpassword',
    ]);

    $response->assertStatus(302);

    $response->assertSessionHasErrors([
        'email'
    ]);
});


it('fails login when email not found', function () {

    $response = $this->post('/login', [
        'email' => 'notfound@gmail.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(302);

    $response->assertSessionHasErrors([
        'email'
    ]);
});


it('fails login validation', function () {

    $response = $this->post('/login', []);

    $response->assertStatus(302);

    $response->assertSessionHasErrors([
        'email',
        'password'
    ]);
});