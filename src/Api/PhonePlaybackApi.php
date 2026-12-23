<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTO\{APIError, PhonePlaybackBody, PhonePlaybackResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PhonePlaybackApi extends NeutrinoAPISDK
{
    public static function post(
        PhonePlaybackBody $body,
        ?Connector $connector = null,
    ): PhonePlaybackResponse|APIError|null {
        /** @var PhonePlaybackResponse|APIError|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/phone-playback',
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => PhonePlaybackResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
