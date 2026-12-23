<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Api;

use \NeutrinoAPISDK\NeutrinoAPISDK;
use \NeutrinoAPISDK\DTO\{APIError, SMSVerifyBody, SMSVerifyResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SmsVerifyApi extends NeutrinoAPISDK
{
    public static function post(
        SMSVerifyBody $body,
        ?Connector $connector = null,
    ): SMSVerifyResponse|APIError|null {
        /** @var SMSVerifyResponse|APIError|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/sms-verify',
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'api-key' => [],
                    'user-id' => [],
                ],
            ],
            responses: [200 => SMSVerifyResponse::class, 400 => APIError::class, 403 => APIError::class, 500 => APIError::class, 'default' => APIError::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
