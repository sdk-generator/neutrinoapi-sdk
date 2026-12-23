<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, IPProbeResponse};
use \NeutrinoAPISDK\Query\IPProbeQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class IpProbeApi extends NeutrinoAPISDK
{
    public static function get(
        IPProbeQuery $query,
        ?Connector $connector = null,
    ): IPProbeResponse|APIError|null {
        /** @var IPProbeResponse|APIError|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ip-probe',
            query: $query,
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => IPProbeResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
