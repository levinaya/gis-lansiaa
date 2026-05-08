<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('user can login with correct credentials', function () {

    $user = User::factory()->create([
        'password' => Hash::make('password123')
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password123'
    ]);

    $response->assertRedirect('/dashboard');
});

test('user cannot login with incorrect password', function () {

    $user = User::factory()->create([
        'password' => Hash::make('password123')
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'salahpassword'
    ]);

    $response->assertSessionHasErrors();
});