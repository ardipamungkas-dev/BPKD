<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('admin can log in with email and password', function () {
    $user = User::query()->updateOrCreate(
        ['email' => 'admin-login-test@mail.com'],
        [
            'name' => 'Admin Login Test',
            'password' => Hash::make('login-test-password'),
        ]
    );

    $this->post('/login', [
        'email' => 'admin-login-test@mail.com',
        'password' => 'login-test-password',
    ])
        ->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($user);

    $user->delete();
});

test('wrong login credentials are rejected', function () {
    $this->post('/login', [
        'email' => 'akun-yang-tidak-ada@mail.com',
        'password' => 'password-salah',
    ])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('users can log in with username and password', function () {
    $user = User::query()->updateOrCreate(
        ['email' => 'role-login-test@mail.com'],
        [
            'name' => 'Role Login Test',
            'username' => 'ROLE LOGIN TEST',
            'password' => Hash::make('role-login-password'),
        ]
    );

    $this->post('/login', [
        'email' => '  role login test  ',
        'password' => 'role-login-password',
    ])
        ->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($user);

    $user->delete();
});
