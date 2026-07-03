<?php

namespace App\Services;

use App\Support\MailServer;
use Illuminate\Support\Str;

class MobileConfigGenerator
{
    public function __construct(
        private readonly PlistWriter $plist,
        private readonly ProfileSigner $signer,
    ) {}

    public function generate(
        MailServer $server,
        string $firstName,
        string $lastName,
        string $loginLocalPart,
        string $password,
    ): string {
        $xml = $this->plist->toXml($this->buildConfiguration($server, $firstName, $lastName, $loginLocalPart, $password));

        return $this->signer->canSign($server) ? $this->signer->sign($xml, $server) : $xml;
    }

    /**
     * @return array<string, mixed>
     */
    private function buildConfiguration(
        MailServer $server,
        string $firstName,
        string $lastName,
        string $loginLocalPart,
        string $password,
    ): array {
        $fullName = "{$firstName} {$lastName}";
        $email = $server->emailAddress($loginLocalPart);
        $username = $server->imapUsername($loginLocalPart);

        return [
            'PayloadContent' => [
                [
                    'EmailAccountDescription' => $server->organization,
                    'EmailAccountName' => $fullName,
                    'EmailAccountType' => 'EmailTypeIMAP',
                    'EmailAddress' => $email,
                    'IncomingMailServerAuthentication' => 'EmailAuthPassword',
                    'IncomingMailServerHostName' => $server->imapHost,
                    'IncomingMailServerPortNumber' => $server->imapPort,
                    'IncomingMailServerUseSSL' => $server->imapSsl,
                    'IncomingMailServerUsername' => $username,
                    'IncomingPassword' => $password,
                    'OutgoingMailServerAuthentication' => 'EmailAuthPassword',
                    'OutgoingMailServerHostName' => $server->smtpHost,
                    'OutgoingMailServerPortNumber' => $server->smtpPort,
                    'OutgoingMailServerUseSSL' => $server->smtpSsl,
                    'OutgoingMailServerUsername' => $username,
                    'OutgoingPasswordSameAsIncomingPassword' => true,
                    'PayloadDescription' => 'Настройка почтового аккаунта',
                    'PayloadDisplayName' => "IMAP ({$email})",
                    'PayloadIdentifier' => "{$server->identifierPrefix}.{$loginLocalPart}.mail",
                    'PayloadOrganization' => $server->organization,
                    'PayloadType' => 'com.apple.mail.managed',
                    'PayloadUUID' => (string) Str::uuid(),
                    'PayloadVersion' => 1,
                ],
            ],
            'PayloadDescription' => 'Конфигурация почтового профиля',
            'PayloadDisplayName' => "{$server->organization}: {$fullName}",
            'PayloadIdentifier' => "{$server->identifierPrefix}.{$loginLocalPart}",
            'PayloadOrganization' => $server->organization,
            'PayloadRemovalDisallowed' => false,
            'PayloadType' => 'Configuration',
            'PayloadUUID' => (string) Str::uuid(),
            'PayloadVersion' => 1,
        ];
    }
}
