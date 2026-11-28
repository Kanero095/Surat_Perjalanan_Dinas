<?php

it('blocks public GET requests to register route', function () {
    $response = $this->get('/register');

    $response->assertNotFound();
});

it('blocks public POST requests to register route', function () {
    $response = $this->post('/register', [
        'name' => 'Unauthorized User',
        'email' => 'outsider@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertNotFound();
    $this->assertDatabaseMissing('users', ['email' => 'outsider@example.com']);
});

it('does not render any register link on the login page', function () {
    $response = $this->get(route('login'));

    $response->assertOk()
        ->assertDontSee('/register')
        ->assertDontSee('Register');
});
