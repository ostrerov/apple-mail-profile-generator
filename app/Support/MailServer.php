<?php

namespace App\Support;

final readonly class MailServer
{
    public function __construct(
        public string $key,
        public string $label,
        public string $organization,
        public string $identifierPrefix,
        public string $loginDomain,
        public string $emailDomain,
        public string $imapHost,
        public int $imapPort,
        public bool $imapSsl,
        public string $smtpHost,
        public int $smtpPort,
        public bool $smtpSsl,
        public bool $verifyCredentials = true,
        public ?string $signingCertificate = null,
        public ?string $signingPrivateKey = null,
        public ?string $signingCaBundle = null,
    ) {}

    /**
     * @param  array{
     *     label?: string|null,
     *     organization?: string|null,
     *     identifier_prefix?: string|null,
     *     login_domain?: string|null,
     *     email_domain?: string|null,
     *     imap?: array{host?: string|null, port?: int, ssl?: bool},
     *     smtp?: array{host?: string|null, port?: int, ssl?: bool},
     *     verify_credentials?: bool,
     *     signing?: array{certificate?: string|null, private_key?: string|null, ca_bundle?: string|null},
     * }  $config
     */
    public static function fromArray(string $key, array $config): self
    {
        return new self(
            key: $key,
            label: $config['label'] ?? $key,
            organization: $config['organization'] ?? $key,
            identifierPrefix: $config['identifier_prefix'] ?? "generated.mailprofile.{$key}",
            loginDomain: (string) ($config['login_domain'] ?? ''),
            emailDomain: (string) ($config['email_domain'] ?? ''),
            imapHost: (string) ($config['imap']['host'] ?? ''),
            imapPort: (int) ($config['imap']['port'] ?? 143),
            imapSsl: (bool) ($config['imap']['ssl'] ?? false),
            smtpHost: (string) ($config['smtp']['host'] ?? ''),
            smtpPort: (int) ($config['smtp']['port'] ?? 587),
            smtpSsl: (bool) ($config['smtp']['ssl'] ?? false),
            verifyCredentials: (bool) ($config['verify_credentials'] ?? true),
            signingCertificate: $config['signing']['certificate'] ?? null,
            signingPrivateKey: $config['signing']['private_key'] ?? null,
            signingCaBundle: $config['signing']['ca_bundle'] ?? null,
        );
    }

    public function imapUsername(string $loginLocalPart): string
    {
        return "{$loginLocalPart}@{$this->loginDomain}";
    }

    public function emailAddress(string $loginLocalPart): string
    {
        return "{$loginLocalPart}@{$this->emailDomain}";
    }

    public function hasSigningConfigured(): bool
    {
        return $this->signingCertificate !== null
            && $this->signingPrivateKey !== null
            && $this->signingCaBundle !== null;
    }
}
