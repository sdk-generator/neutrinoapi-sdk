<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, UALookupResponse};
use \NeutrinoAPISDK\Query\UALookupQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class UaLookupApi extends NeutrinoAPISDK
{
    public static function get(
        UALookupQuery $query,
        ?Connector $connector = null,
    ): UALookupResponse|APIError|null {
        /** @var UALookupResponse|APIError|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ua-lookup',
            query: $query,
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => UALookupResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
