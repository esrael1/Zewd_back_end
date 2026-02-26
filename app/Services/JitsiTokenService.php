<?php

namespace App\Services;

use Firebase\JWT\JWT;

class JitsiTokenService
{
    /**
     * Generate a JWT token for Jitsi Meet.
     *
     * @param string $userName
     * @param string $roomName
     * @param bool $isModerator
     * @return string
     */
    public static function generateToken($userName, $roomName, $isModerator = false)
    {
        $appId = env('JITSI_APP_ID', 'zewd_app');
        $secret = env('JITSI_JWT_SECRET', 'zewd_jitsi_secret_key');

        $payload = [
            'iss' => $appId,
            'aud' => $appId,
            'sub' => $appId,
            'iat' => time(),
            'exp' => time() + 3600, // Token valid for 1 hour
            'room' => $roomName,
            'context' => [
                'user' => [
                    'name' => $userName,
                    'affiliation' => $isModerator ? 'owner' : 'member',
                ],
                'features' => [
                    'livestreaming' => true,
                    'recording' => true,
                    'transcription' => true,
                    'outbound-call' => false,
                ]
            ]
        ];

        return JWT::encode($payload, $secret, 'HS256');
    }
}
