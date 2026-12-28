<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, HLRLookupResponse};
use \NeutrinoAPISDK\Query\HlrLookup\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class HlrLookupApi extends NeutrinoAPISDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): HLRLookupResponse|APIError|null {
        /** @var HLRLookupResponse|APIError|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/hlr-lookup',
            query: $query,
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => HLRLookupResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
