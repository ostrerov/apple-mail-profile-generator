<?php

use App\Exceptions\ImapConnectionException;
use App\Services\ImapCredentialsChecker;
use Illuminate\Support\Facades\Exceptions;

use function Pest\Laravel\mock;

beforeEach(function () {
    $this->withoutVite();
    config()->set('mail-profiles.servers', mailServerFixtures());
});

test('rejects a missing required field', function (string $field) {
    mock(ImapCredentialsChecker::class)->shouldReceive('check')->andReturn(true);

    $this->from('/mp')
        ->post('/mp', validProfileData([$field => '']))
        ->assertRedirect('/mp')
        ->assertInvalid([$field]);
})->with(['first_name', 'last_name', 'login', 'password']);

test('accepts valid data', function () {
    mock(ImapCredentialsChecker::class)->shouldReceive('check')->once()->andReturn(true);

    $this->post('/mp', validProfileData())
        ->assertValid()
        ->assertSuccessful();
});

test('passes the derived imap username and password to the checker', function () {
    mock(ImapCredentialsChecker::class)
        ->shouldReceive('check')
        ->once()
        ->withArgs(fn ($server, string $username, string $password): bool => $username === 'uid@wz.stnet' && $password === 'secret')
        ->andReturn(true);

    $this->post('/mp', validProfileData(['login' => 'uid@corp.example']))->assertSuccessful();
});

test('rejects invalid credentials', function () {
    mock(ImapCredentialsChecker::class)->shouldReceive('check')->once()->andReturn(false);

    $this->from('/mp')
        ->post('/mp', validProfileData())
        ->assertRedirect('/mp')
        ->assertInvalid(['password' => 'Неверный логин или пароль.']);
});

test('reports a connection failure as a validation error', function () {
    Exceptions::fake();

    mock(ImapCredentialsChecker::class)
        ->shouldReceive('check')
        ->once()
        ->andThrow(new ImapConnectionException('connection refused'));

    $this->from('/mp')
        ->post('/mp', validProfileData())
        ->assertRedirect('/mp')
        ->assertInvalid(['password' => 'Не удалось подключиться к почтовому серверу. Попробуйте позже.']);

    Exceptions::assertReported(ImapConnectionException::class);
});

test('skips the imap check when verification is disabled', function () {
    config()->set('mail-profiles.servers.mp.verify_credentials', false);

    mock(ImapCredentialsChecker::class)->shouldNotReceive('check');

    $this->post('/mp', validProfileData())->assertSuccessful();
});
