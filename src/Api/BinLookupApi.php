<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, BINLookupResponse};
use \NeutrinoAPISDK\Query\BINLookupQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BinLookupApi extends NeutrinoAPISDK
{
    public static function get(
        BINLookupQuery $query,
        ?Connector $connector = null,
    ): BINLookupResponse|APIError|null {
        /** @var BINLookupResponse|APIError|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/bin-lookup',
            query: $query,
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => BINLookupResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
