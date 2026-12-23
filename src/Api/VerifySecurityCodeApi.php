<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, VerifySecurityCodeResponse};
use \NeutrinoAPISDK\Query\VerifySecurityCodeQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VerifySecurityCodeApi extends NeutrinoAPISDK
{
    public static function get(
        VerifySecurityCodeQuery $query,
        ?Connector $connector = null,
    ): VerifySecurityCodeResponse|APIError|null {
        /** @var VerifySecurityCodeResponse|APIError|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/verify-security-code',
            query: $query,
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => VerifySecurityCodeResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
