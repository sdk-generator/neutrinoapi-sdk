<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, HostReputationResponse};
use \NeutrinoAPISDK\Query\HostReputationQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class HostReputationApi extends NeutrinoAPISDK
{
    public static function get(
        HostReputationQuery $query,
        ?Connector $connector = null,
    ): HostReputationResponse|APIError|null {
        /** @var HostReputationResponse|APIError|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/host-reputation',
            query: $query,
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => HostReputationResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
