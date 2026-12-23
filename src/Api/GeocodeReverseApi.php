<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, GeocodeReverseResponse};
use \NeutrinoAPISDK\Query\GeocodeReverseQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class GeocodeReverseApi extends NeutrinoAPISDK
{
    public static function get(
        GeocodeReverseQuery $query,
        ?Connector $connector = null,
    ): GeocodeReverseResponse|APIError|null {
        /** @var GeocodeReverseResponse|APIError|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/geocode-reverse',
            query: $query,
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => GeocodeReverseResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
