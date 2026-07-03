<?php

use App\Services\ImapCredentialsChecker;

use function Pest\Laravel\mock;

beforeEach(function () {
    $this->withoutVite();
    config()->set('mail-profiles.servers', mailServerFixtures());
    mock(ImapCredentialsChecker::class)->shouldReceive('check')->andReturn(true);
});

test('generates a downloadable mobileconfig profile', function () {
    $this->post('/mp', validProfileData())
        ->assertSuccessful()
        ->assertDownload('uid-mp.mobileconfig')
        ->assertHeader('content-type', 'application/x-apple-aspen-config');
});

test('profile is valid xml with the expected payload keys', function () {
    $xml = $this->post('/mp', validProfileData())->streamedContent();

    $document = new DOMDocument;

    expect($document->loadXML($xml))->toBeTrue()
        ->and($xml)
        ->toContain('<string>com.apple.mail.managed</string>')
        ->toContain('<string>EmailTypeIMAP</string>')
        ->toContain('<string>EmailAuthPassword</string>')
        ->toContain('<string>imap7.wz.stnet</string>')
        ->toContain('<integer>143</integer>')
        ->toContain('<integer>587</integer>')
        ->toContain('<string>secret</string>')
        ->toMatch('/<key>IncomingMailServerUseSSL<\/key>\s*<false\/>/')
        ->toMatch('/<key>OutgoingMailServerUseSSL<\/key>\s*<false\/>/')
        ->toMatch('/<key>OutgoingPasswordSameAsIncomingPassword<\/key>\s*<true\/>/')
        ->toMatch('/<key>PayloadRemovalDisallowed<\/key>\s*<false\/>/');
});

test('derives the username and email from the login', function (string $login) {
    $xml = $this->post('/mp', validProfileData(['login' => $login]))->streamedContent();

    expect($xml)
        ->toContain('<string>uid@wz.stnet</string>')
        ->toContain('<string>uid@wizard.ua</string>')
        ->toContain('<string>Иван Иванов</string>')
        ->not->toContain('uid@corp.example');
})->with([
    'голый логин' => 'uid',
    'логин с доменом' => 'uid@corp.example',
]);

test('escapes special characters in user input', function () {
    $xml = $this->post('/mp', validProfileData([
        'first_name' => 'Иван&<Ко>',
        'password' => 'p&<ss>"w',
    ]))->streamedContent();

    $document = new DOMDocument;

    expect($document->loadXML($xml))->toBeTrue()
        ->and($xml)
        ->not->toContain('p&<ss>')
        ->toContain('<string>p&amp;&lt;ss&gt;&quot;w</string>')
        ->toContain('<string>Иван&amp;&lt;Ко&gt; Иванов</string>');
});

test('payload uuids are unique local uuids', function () {
    $xml = $this->post('/mp', validProfileData())->streamedContent();

    preg_match_all('/<key>PayloadUUID<\/key>\s*<string>([^<]+)<\/string>/', $xml, $matches);

    expect($matches[1])->toHaveCount(2)
        ->each->toMatch('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i');

    expect($matches[1][0])->not->toBe($matches[1][1]);
});

test('returns 404 when posting to an unknown server', function () {
    $this->post('/unknown', validProfileData())->assertNotFound();
});
