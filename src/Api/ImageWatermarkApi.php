<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\APIError;
use \NeutrinoAPISDK\DTOs\ImageWatermark\Post;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ImageWatermarkApi extends NeutrinoAPISDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): ResponseInterface|APIError|null {
        /** @var ResponseInterface|APIError|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/image-watermark',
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
