<?php

namespace App\Libraries;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTService
{
    public static function generate(array $data): string
    {
        $payload = [
            'iat' => time(),
            'exp' => time() + env('JWT_EXPIRE'),
            'data' => $data,
        ];

        return JWT::encode(
            $payload,
            env('JWT_SECRET'),
            env('JWT_ALGORITHM')
        );
    }

    public static function verify(string $token)
    {
        return JWT::decode(
            $token,
            new Key(
                env('JWT_SECRET'),
                env('JWT_ALGORITHM')
            )
        );
    }
}
