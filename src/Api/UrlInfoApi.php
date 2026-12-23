<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, URLInfoResponse};
use \NeutrinoAPISDK\Query\URLInfoQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class UrlInfoApi extends NeutrinoAPISDK
{
    public static function get(
        URLInfoQuery $query,
        ?Connector $connector = null,
    ): URLInfoResponse|APIError|null {
        /** @var URLInfoResponse|APIError|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/url-info',
            query: $query,
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => URLInfoResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
