<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, PhoneVerifyResponse};
use \NeutrinoAPISDK\DTOs\PhoneVerify\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PhoneVerifyApi extends NeutrinoAPISDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): PhoneVerifyResponse|APIError|null {
        /** @var PhoneVerifyResponse|APIError|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/phone-verify',
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => PhoneVerifyResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
