<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, ConvertResponse};
use \NeutrinoAPISDK\Query\ConvertQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ConvertApi extends NeutrinoAPISDK
{
    public static function get(
        ConvertQuery $query,
        ?Connector $connector = null,
    ): ConvertResponse|APIError|null {
        /** @var ConvertResponse|APIError|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/convert',
            query: $query,
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => ConvertResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
