<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, GeocodeAddressResponse};
use \NeutrinoAPISDK\Query\GeocodeAddressQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class GeocodeAddressApi extends NeutrinoAPISDK
{
    public static function get(
        ?GeocodeAddressQuery $query = null,
        ?Connector $connector = null,
    ): GeocodeAddressResponse|APIError|null {
        /** @var GeocodeAddressResponse|APIError|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/geocode-address',
            query: $query,
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => GeocodeAddressResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
