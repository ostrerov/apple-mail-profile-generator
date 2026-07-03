<?php

namespace App\Services;

use App\Exceptions\ImapConnectionException;
use App\Support\MailServer;

class ImapCredentialsChecker
{
    private const int TIMEOUT_SECONDS = 5;

    private const int MAX_RESPONSE_LINES = 100;

    /**
     * Проверяет учётные данные через IMAP LOGIN без ext-imap: соединение,
     * приветствие, LOGIN quoted-строками, разбор tagged-ответа, LOGOUT.
     *
     * @throws ImapConnectionException
     */
    public function check(MailServer $server, string $username, string $password): bool
    {
        $address = sprintf('%s://%s:%d', $server->imapSsl ? 'tls' : 'tcp', $server->imapHost, $server->imapPort);

        $stream = @stream_socket_client($address, $errorCode, $errorMessage, self::TIMEOUT_SECONDS);

        if ($stream === false) {
            throw new ImapConnectionException("IMAP connection to {$address} failed: {$errorMessage} ({$errorCode})");
        }

        stream_set_timeout($stream, self::TIMEOUT_SECONDS);

        try {
            if (! str_starts_with($this->readLine($stream), '* OK')) {
                throw new ImapConnectionException("Unexpected IMAP greeting from {$address}.");
            }

            fwrite($stream, sprintf("A1 LOGIN %s %s\r\n", $this->quote($username), $this->quote($password)));

            $authenticated = $this->readTaggedResponse($stream, 'A1');

            fwrite($stream, "A2 LOGOUT\r\n");

            return $authenticated;
        } finally {
            fclose($stream);
        }
    }

    /**
     * @param  resource  $stream
     *
     * @throws ImapConnectionException
     */
    private function readLine($stream): string
    {
        $line = fgets($stream, 4096);

        if ($line === false || stream_get_meta_data($stream)['timed_out']) {
            throw new ImapConnectionException('IMAP server did not respond in time.');
        }

        return $line;
    }

    /**
     * @param  resource  $stream
     *
     * @throws ImapConnectionException
     */
    private function readTaggedResponse($stream, string $tag): bool
    {
        for ($i = 0; $i < self::MAX_RESPONSE_LINES; $i++) {
            $line = $this->readLine($stream);

            if (str_starts_with($line, "{$tag} ")) {
                return str_starts_with($line, "{$tag} OK");
            }
        }

        throw new ImapConnectionException('IMAP server sent too many response lines.');
    }

    private function quote(string $value): string
    {
        return '"'.addcslashes($value, '\\"').'"';
    }
}
