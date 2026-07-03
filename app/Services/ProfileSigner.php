<?php

namespace App\Services;

use App\Support\MailServer;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use RuntimeException;

class ProfileSigner
{
    public function canSign(MailServer $server): bool
    {
        if (! $server->hasSigningConfigured()) {
            return false;
        }

        $missing = array_filter(
            [$server->signingCertificate, $server->signingPrivateKey, $server->signingCaBundle],
            fn (string $path): bool => ! is_file($path),
        );

        if ($missing !== []) {
            Log::warning(
                "Profile signing is configured for [{$server->key}] but certificate files are missing; serving unsigned.",
                ['missing' => array_values($missing)],
            );

            return false;
        }

        return true;
    }

    /**
     * Подписывает XML профиля через `openssl smime` и возвращает DER-байты.
     * Временные файлы содержат пароль открытым текстом — удаляются в finally.
     */
    public function sign(string $xml, MailServer $server): string
    {
        $infile = tempnam(sys_get_temp_dir(), 'mobileconfig_');
        $outfile = tempnam(sys_get_temp_dir(), 'mobileconfig_');

        try {
            if ($infile === false || $outfile === false) {
                throw new RuntimeException('Unable to create temporary files for profile signing.');
            }

            file_put_contents($infile, $xml);

            $result = Process::run([
                'openssl', 'smime', '-sign',
                '-signer', $server->signingCertificate,
                '-inkey', $server->signingPrivateKey,
                '-certfile', $server->signingCaBundle,
                '-nodetach', '-outform', 'der',
                '-in', $infile,
                '-out', $outfile,
            ]);

            if (! $result->successful()) {
                throw new RuntimeException("openssl smime signing failed for [{$server->key}]: ".$result->errorOutput());
            }

            $signed = file_get_contents($outfile);

            if ($signed === false || $signed === '') {
                throw new RuntimeException("openssl smime produced no output for [{$server->key}].");
            }

            return $signed;
        } finally {
            if ($infile !== false) {
                @unlink($infile);
            }

            if ($outfile !== false) {
                @unlink($outfile);
            }
        }
    }
}
