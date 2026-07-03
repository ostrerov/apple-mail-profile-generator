<?php

use App\Services\ImapCredentialsChecker;
use App\Services\ProfileSigner;

use function Pest\Laravel\mock;

beforeEach(function () {
    $this->withoutVite();
    config()->set('mail-profiles.servers', mailServerFixtures());
    mock(ImapCredentialsChecker::class)->shouldReceive('check')->andReturn(true);
});

test('serves an unsigned profile when signing is not configured', function () {
    $xml = $this->post('/mp', validProfileData())->streamedContent();

    expect($xml)->toStartWith('<?xml');
});

test('signs the profile when the signer is available', function () {
    $signer = mock(ProfileSigner::class);
    $signer->shouldReceive('canSign')->once()->andReturn(true);
    $signer->shouldReceive('sign')->once()->andReturn('SIGNED-DER');

    $response = $this->post('/mp', validProfileData())->assertSuccessful();

    expect($response->streamedContent())->toBe('SIGNED-DER');
});

test('fails loudly when signing throws', function () {
    $signer = mock(ProfileSigner::class);
    $signer->shouldReceive('canSign')->once()->andReturn(true);
    $signer->shouldReceive('sign')->once()->andThrow(new RuntimeException('openssl smime signing failed'));

    $this->post('/mp', validProfileData())->assertServerError();
});
