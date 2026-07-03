<?php

beforeEach(function () {
    $this->withoutVite();
    config()->set('mail-profiles.servers', mailServerFixtures());
});

test('form page renders the four fields for a known server', function () {
    $this->get('/mp')
        ->assertSuccessful()
        ->assertSee('Mail Profile')
        ->assertSee('Имя')
        ->assertSee('Фамилия')
        ->assertSee('Логин')
        ->assertSee('Пароль')
        ->assertSee('name="first_name"', false)
        ->assertSee('name="last_name"', false)
        ->assertSee('name="login"', false)
        ->assertSee('name="password"', false);
});

test('form page returns 404 for an unknown server', function () {
    $this->get('/unknown')->assertNotFound();
});
