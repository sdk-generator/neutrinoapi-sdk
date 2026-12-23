<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, IPInfoResponse};
use \NeutrinoAPISDK\Query\IPInfoQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class IpInfoApi extends NeutrinoAPISDK
{
    public static function get(
        IPInfoQuery $query,
        ?Connector $connector = null,
    ): IPInfoResponse|APIError|null {
        /** @var IPInfoResponse|APIError|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ip-info',
            query: $query,
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => IPInfoResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
