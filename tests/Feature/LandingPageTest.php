<?php

beforeEach(function () {
    $this->withoutVite();
    config()->set('mail-profiles.servers', mailServerFixtures());
});

test('landing page shows a button per configured server', function () {
    $this->get('/')
        ->assertSuccessful()
        ->assertSee('Mail Profile')
        ->assertSee('Solpo Mail')
        ->assertSee(route('profiles.create', 'mp'))
        ->assertSee(route('profiles.create', 'solpo'));
});

test('landing page shows an empty state when no servers are configured', function () {
    config()->set('mail-profiles.servers', []);

    $this->get('/')
        ->assertSuccessful()
        ->assertSee('Почтовые серверы не настроены.');
});
