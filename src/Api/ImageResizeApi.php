<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\APIError;
use \NeutrinoAPISDK\DTOs\ImageResize\Post;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ImageResizeApi extends NeutrinoAPISDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): ResponseInterface|APIError|null {
        /** @var ResponseInterface|APIError|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/image-resize',
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            stream: true,
            responses: [200 => ResponseInterface::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
