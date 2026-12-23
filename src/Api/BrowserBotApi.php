<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTO\{APIError, BrowserBotBody, BrowserBotResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BrowserBotApi extends NeutrinoAPISDK
{
    public static function post(
        BrowserBotBody $body,
        ?Connector $connector = null,
    ): BrowserBotResponse|APIError|null {
        /** @var BrowserBotResponse|APIError|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/browser-bot',
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => BrowserBotResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
