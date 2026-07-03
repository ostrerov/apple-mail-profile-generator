<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
 // ->use(RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

/**
 * Тестовые конфигурации почтовых серверов (аналог значений из .env).
 *
 * @return array<string, array<string, mixed>>
 */
function mailServerFixtures(): array
{
    return [
        'mp' => [
            'label' => 'Mail Profile',
            'organization' => 'MailProfile',
            'identifier_prefix' => 'test.mailprofile.mp',
            'login_domain' => 'wz.stnet',
            'email_domain' => 'wizard.ua',
            'imap' => ['host' => 'imap7.wz.stnet', 'port' => 143, 'ssl' => false],
            'smtp' => ['host' => 'imap7.wz.stnet', 'port' => 587, 'ssl' => false],
            'verify_credentials' => true,
            'signing' => ['certificate' => null, 'private_key' => null, 'ca_bundle' => null],
        ],
        'solpo' => [
            'label' => 'Solpo Mail',
            'organization' => 'Solpo',
            'identifier_prefix' => 'test.mailprofile.solpo',
            'login_domain' => 'solpo.eu',
            'email_domain' => 'solpo.eu',
            'imap' => ['host' => 'solpo.wz.stnet', 'port' => 143, 'ssl' => false],
            'smtp' => ['host' => 'solpo.wz.stnet', 'port' => 25, 'ssl' => false],
            'verify_credentials' => true,
            'signing' => ['certificate' => null, 'private_key' => null, 'ca_bundle' => null],
        ],
    ];
}

/**
 * @param  array<string, string>  $overrides
 * @return array<string, string>
 */
function validProfileData(array $overrides = []): array
{
    return array_merge([
        'first_name' => 'Иван',
        'last_name' => 'Иванов',
        'login' => 'uid',
        'password' => 'secret',
    ], $overrides);
}
