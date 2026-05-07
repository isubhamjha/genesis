<?php

namespace App\Support;

class Jwt
{
    private static function b64u(string $s): string
    {
        return rtrim(strtr(base64_encode($s), '+/', '-_'), '=');
    }

    private static function b64uDecode(string $s): string
    {
        $pad = strlen($s) % 4;
        if ($pad) $s .= str_repeat('=', 4 - $pad);
        return base64_decode(strtr($s, '-_', '+/'));
    }

    public static function issue(string $userId, string $email): string
    {
        $secret = env('JWT_SECRET');
        $header  = self::b64u(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $payload = self::b64u(json_encode([
            'sub'   => $userId,
            'email' => $email,
            'iat'   => time(),
            'exp'   => time() + 60 * 60 * 24,
        ]));
        $sig = self::b64u(hash_hmac('sha256', "$header.$payload", $secret, true));
        return "$header.$payload.$sig";
    }

    public static function verify(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return null;
        [$h, $p, $s] = $parts;

        $expected = self::b64u(hash_hmac('sha256', "$h.$p", env('JWT_SECRET'), true));
        if (! hash_equals($expected, $s)) return null;

        $claims = json_decode(self::b64uDecode($p), true);
        if (! is_array($claims)) return null;
        if (isset($claims['exp']) && $claims['exp'] < time()) return null;

        return $claims;
    }
}
