<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Env;

final class Mailer
{
    public static function isConfigured(): bool
    {
        return Env::bool('MAIL_ENABLED', false)
            && trim((string) Env::get('MAIL_HOST', '')) !== ''
            && trim((string) Env::get('MAIL_FROM_ADDRESS', '')) !== '';
    }

    /**
     * Send an email via configured SMTP. Returns false if mail is not configured
     * or if delivery fails — never reports a fake success.
     */
    public static function send(string $to, string $subject, string $htmlBody, ?string $replyTo = null): bool
    {
        if (!self::isConfigured() || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $host = (string) Env::get('MAIL_HOST', '');
        $port = Env::int('MAIL_PORT', 587);
        $encryption = strtolower((string) Env::get('MAIL_ENCRYPTION', 'tls'));
        $username = (string) Env::get('MAIL_USERNAME', '');
        $password = (string) Env::get('MAIL_PASSWORD', '');
        $fromEmail = (string) Env::get('MAIL_FROM_ADDRESS', '');
        $fromName = (string) Env::get('MAIL_FROM_NAME', 'Aarnik Technology');

        $remote = ($encryption === 'ssl' ? 'ssl://' : '') . $host . ':' . $port;
        $fp = @stream_socket_client($remote, $errno, $errstr, 10);
        if (!$fp) {
            error_log("[SMTP Error] {$errstr} ({$errno})");
            return false;
        }

        $read = static function () use ($fp): string {
            $resp = '';
            while (($line = fgets($fp, 515)) !== false) {
                $resp .= $line;
                if (isset($line[3]) && $line[3] === ' ') {
                    break;
                }
            }
            return $resp;
        };

        $write = static function (string $cmd) use ($fp): void {
            fwrite($fp, $cmd . "\r\n");
        };

        try {
            $read();
            $write('EHLO localhost');
            $read();

            if ($encryption === 'tls') {
                $write('STARTTLS');
                $tlsResp = $read();
                if (!str_starts_with($tlsResp, '220')) {
                    fclose($fp);
                    return false;
                }
                if (!@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    fclose($fp);
                    return false;
                }
                $write('EHLO localhost');
                $read();
            }

            if ($username !== '') {
                $write('AUTH LOGIN');
                $read();
                $write(base64_encode($username));
                $read();
                $write(base64_encode($password));
                $authResp = $read();
                if (!str_starts_with($authResp, '235')) {
                    fclose($fp);
                    return false;
                }
            }

            $write("MAIL FROM:<{$fromEmail}>");
            $read();
            $write("RCPT TO:<{$to}>");
            $rcptResp = $read();
            if (!str_starts_with($rcptResp, '250') && !str_starts_with($rcptResp, '251')) {
                fclose($fp);
                return false;
            }
            $write('DATA');
            $read();

            $headers = [
                'Date: ' . date('r'),
                'From: ' . mb_encode_mimeheader($fromName, 'UTF-8') . " <{$fromEmail}>",
                "To: <{$to}>",
                'Subject: ' . mb_encode_mimeheader($subject, 'UTF-8'),
                'MIME-Version: 1.0',
                'Content-Type: text/html; charset=UTF-8',
            ];
            if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
                $headers[] = "Reply-To: <{$replyTo}>";
            }

            $safeBody = str_replace("\r\n.", "\r\n..", $htmlBody);
            $write(implode("\r\n", $headers) . "\r\n\r\n" . $safeBody . "\r\n.");
            $dataResp = $read();
            $write('QUIT');
            fclose($fp);

            return str_starts_with($dataResp, '250');
        } catch (\Throwable $e) {
            error_log('[SMTP Exception] ' . $e->getMessage());
            @fclose($fp);
            return false;
        }
    }
}
