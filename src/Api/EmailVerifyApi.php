<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, EmailVerifyResponse};
use \NeutrinoAPISDK\Query\EmailVerify\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class EmailVerifyApi extends NeutrinoAPISDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): EmailVerifyResponse|APIError|null {
        /** @var EmailVerifyResponse|APIError|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/email-verify',
            query: $query,
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => EmailVerifyResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
