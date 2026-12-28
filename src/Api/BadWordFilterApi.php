<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, BadWordFilterResponse};
use \NeutrinoAPISDK\DTOs\BadWordFilter\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BadWordFilterApi extends NeutrinoAPISDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): BadWordFilterResponse|APIError|null {
        /** @var BadWordFilterResponse|APIError|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/bad-word-filter',
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => BadWordFilterResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
