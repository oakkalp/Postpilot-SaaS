<?php

namespace App\Services;

/**
 * TOTP (RFC 6238) tabanlı 2FA servisi — kütüphane gerektirmez.
 * Google Authenticator, Authy, vb. ile uyumlu.
 */
class TwoFactorService
{
    private const CHARS   = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    private const DIGITS  = 6;
    private const PERIOD  = 30; // saniye

    /**
     * 16 karakterlik Base32 secret üret.
     */
    public function generateSecret(): string
    {
        $secret = '';
        for ($i = 0; $i < 16; $i++) {
            $secret .= self::CHARS[random_int(0, 31)];
        }
        return $secret;
    }

    /**
     * Google Authenticator için otpauth:// URL üret.
     */
    public function getQrCodeUrl(string $secret, string $email, string $issuer = 'PostPilot'): string
    {
        $label = rawurlencode("{$issuer}:{$email}");
        $params = http_build_query([
            'secret' => $secret,
            'issuer' => $issuer,
            'algorithm' => 'SHA1',
            'digits' => self::DIGITS,
            'period' => self::PERIOD,
        ]);
        $otpauth = "otpauth://totp/{$label}?{$params}";

        // Google Charts QR API (offline alternatifleri de var)
        return 'https://chart.googleapis.com/chart?cht=qr&chs=250x250&chl=' . rawurlencode($otpauth);
    }

    /**
     * Kullanıcının girdiği kodu doğrula (±1 pencere toleransı).
     */
    public function verifyCode(string $secret, string $code): bool
    {
        $code = str_replace(' ', '', $code);
        $time = intdiv(time(), self::PERIOD);

        // ±1 window tolerans (önceki + şimdiki + sonraki)
        for ($i = -1; $i <= 1; $i++) {
            if ($this->generateCode($secret, $time + $i) === $code) {
                return true;
            }
        }
        return false;
    }

    /**
     * Geçerli kodu üret (test için).
     */
    public function currentCode(string $secret): string
    {
        return $this->generateCode($secret, intdiv(time(), self::PERIOD));
    }

    /**
     * 8 adet kurtarma kodu üret.
     */
    public function generateRecoveryCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 8; $i++) {
            $codes[] = strtolower(bin2hex(random_bytes(5))) . '-' . strtolower(bin2hex(random_bytes(5)));
        }
        return $codes;
    }

    /**
     * Kurtarma kodunu doğrula ve kullanıldığını işaretle.
     */
    public function verifyRecoveryCode(array &$codes, string $input): bool
    {
        $input = strtolower(trim($input));
        foreach ($codes as $i => $code) {
            if (hash_equals($code, $input)) {
                array_splice($codes, $i, 1);
                return true;
            }
        }
        return false;
    }

    // ── Dahili ──────────────────────────────────────

    private function generateCode(string $secret, int $timeSlice): string
    {
        $secretBytes = $this->base32Decode($secret);
        $time        = pack('N*', 0) . pack('N*', $timeSlice);
        $hash        = hash_hmac('sha1', $time, $secretBytes, true);
        $offset      = ord($hash[19]) & 0xf;
        $code        = (
            ((ord($hash[$offset + 0]) & 0x7f) << 24) |
            ((ord($hash[$offset + 1]) & 0xff) << 16) |
            ((ord($hash[$offset + 2]) & 0xff) << 8) |
            (ord($hash[$offset + 3]) & 0xff)
        ) % (10 ** self::DIGITS);
        return str_pad((string) $code, self::DIGITS, '0', STR_PAD_LEFT);
    }

    private function base32Decode(string $secret): string
    {
        $secret  = strtoupper($secret);
        $charMap = array_flip(str_split(self::CHARS));
        $binary  = '';
        $buffer  = 0;
        $bitsLeft = 0;
        $output  = '';

        for ($i = 0; $i < strlen($secret); $i++) {
            if (!isset($charMap[$secret[$i]])) continue;
            $buffer   = ($buffer << 5) | $charMap[$secret[$i]];
            $bitsLeft += 5;
            if ($bitsLeft >= 8) {
                $bitsLeft -= 8;
                $output .= chr(($buffer >> $bitsLeft) & 0xff);
            }
        }
        return $output;
    }
}
