<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, IPBlocklistResponse};
use \NeutrinoAPISDK\Query\IPBlocklistQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class IpBlocklistApi extends NeutrinoAPISDK
{
    public static function get(
        IPBlocklistQuery $query,
        ?Connector $connector = null,
    ): IPBlocklistResponse|APIError|null {
        /** @var IPBlocklistResponse|APIError|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ip-blocklist',
            query: $query,
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => IPBlocklistResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
