<?php

use App\Services\PlistWriter;

test('serializes scalar types to plist elements', function () {
    $xml = (new PlistWriter)->toXml([
        'Enabled' => true,
        'Disabled' => false,
        'Port' => 143,
        'Host' => 'imap.example.com',
    ]);

    expect($xml)
        ->toMatch('/<!DOCTYPE plist\s+PUBLIC "-\/\/Apple\/\/DTD PLIST 1.0\/\/EN"\s+"http:\/\/www.apple.com\/DTDs\/PropertyList-1.0.dtd">/')
        ->toContain('<plist version="1.0">')
        ->toMatch('/<key>Enabled<\/key>\s*<true\/>/')
        ->toMatch('/<key>Disabled<\/key>\s*<false\/>/')
        ->toMatch('/<key>Port<\/key>\s*<integer>143<\/integer>/')
        ->toMatch('/<key>Host<\/key>\s*<string>imap\.example\.com<\/string>/');
});

test('escapes xml special characters in strings and keys', function () {
    $xml = (new PlistWriter)->toXml([
        'Va&lue' => 'a<b>&"c"',
    ]);

    expect($xml)
        ->toContain('<key>Va&amp;lue</key>')
        ->toContain('<string>a&lt;b&gt;&amp;&quot;c&quot;</string>')
        ->not->toContain('<string>a<b>');
});

test('serializes nested dicts and lists preserving key order', function () {
    $xml = (new PlistWriter)->toXml([
        'PayloadContent' => [
            ['First' => 1],
            ['Second' => 2],
        ],
        'PayloadType' => 'Configuration',
    ]);

    expect($xml)
        ->toMatch('/<array>\s*<dict>\s*<key>First<\/key>/')
        ->toMatch('/<key>Second<\/key>\s*<integer>2<\/integer>\s*<\/dict>\s*<\/array>/')
        ->and(strpos($xml, '<key>First</key>'))->toBeLessThan(strpos($xml, '<key>Second</key>'))
        ->and(strpos($xml, '</array>'))->toBeLessThan(strpos($xml, '<key>PayloadType</key>'));
});

test('throws for unsupported value types', function () {
    expect(fn (): string => (new PlistWriter)->toXml(['Bad' => 1.5]))
        ->toThrow(InvalidArgumentException::class);
});
