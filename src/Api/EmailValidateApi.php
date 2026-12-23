<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTOs\{APIError, EmailValidateResponse};
use \NeutrinoAPISDK\Query\EmailFixTyposQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class EmailValidateApi extends NeutrinoAPISDK
{
    public static function get(
        EmailFixTyposQuery $query,
        ?Connector $connector = null,
    ): EmailValidateResponse|APIError|null {
        /** @var EmailValidateResponse|APIError|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/email-validate',
            query: $query,
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => EmailValidateResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
