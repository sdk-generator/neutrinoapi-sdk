<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, PhoneValidateResponse};
use \NeutrinoAPISDK\Query\PhoneValidateQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PhoneValidateApi extends NeutrinoAPISDK
{
    public static function get(
        PhoneValidateQuery $query,
        ?Connector $connector = null,
    ): PhoneValidateResponse|APIError|null {
        /** @var PhoneValidateResponse|APIError|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/phone-validate',
            query: $query,
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => PhoneValidateResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
