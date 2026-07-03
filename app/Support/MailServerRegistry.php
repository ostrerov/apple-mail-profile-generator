<?php

namespace App\Support;

class MailServerRegistry
{
    /**
     * @return array<string, MailServer>
     */
    public function all(): array
    {
        return collect(config('mail-profiles.servers', []))
            ->map(fn (array $config, string $key): MailServer => MailServer::fromArray($key, $config))
            ->all();
    }

    public function find(string $key): ?MailServer
    {
        $config = config("mail-profiles.servers.{$key}");

        return is_array($config) ? MailServer::fromArray($key, $config) : null;
    }
}
