<?php

namespace App\Services;

use RuntimeException;

class JwtService
{
    private readonly string $secret;

    public function __construct(
        private readonly int $ttl = 3600,
    ) {
        $this->secret = (string) config('services.jwt.secret', '');

        if ($this->secret === '') {
            throw new RuntimeException('JWT_SECRET is not configured.');
        }
    }

    public function generate(array $claims): string
    {
        $now = time();
        $header = $this->base64UrlEncode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $payload = $this->base64UrlEncode(json_encode([
            ...$claims,
            'iat' => $now,
            'exp' => $now + $this->ttl,
        ]));

        $signature = $this->sign("$header.$payload");

        return "$header.$payload.$signature";
    }

    public function verify(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        [$header, $payload, $signature] = $parts;

        $expected = $this->sign("$header.$payload");
        if (! hash_equals($expected, $signature)) {
            return null;
        }

        $claims = json_decode($this->base64UrlDecode($payload), true);
        if (! is_array($claims) || ($claims['exp'] ?? 0) < time()) {
            return null;
        }

        return $claims;
    }

    private function sign(string $data): string
    {
        $raw = hash_hmac('sha256', $data, $this->secret, true);

        return $this->base64UrlEncode($raw);
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($data, '-_', '+/')) ?: '';
    }
}