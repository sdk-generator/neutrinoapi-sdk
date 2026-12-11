<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Resources;

final class EmailVerify extends \NeutrinoAPISDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/email-verify',
        'security' => [
            [
                'api-key' => [],
                'user-id' => [],
            ],
        ],
        'success' => [
            200,
            'default',
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\NeutrinoAPISDK\\DTOs\\APIError',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\NeutrinoAPISDK\\DTOs\\APIError',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\NeutrinoAPISDK\\DTOs\\APIError',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\NeutrinoAPISDK\\DTOs\\APIError',
                'schemaNullable' => false,
            ],
        ],
        'responseTypes' => [
            200 => [
                'type' => '\\NeutrinoAPISDK\\DTOs\\EmailVerifyResponse',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\NeutrinoAPISDK\\DTOs\\APIError',
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * Email Verify
     *
     * SMTP based email address verification
     */
    public function get(?\NeutrinoAPISDK\Params\Query\EmailVerify\Get $query = null): \NeutrinoAPISDK\DTOs\EmailVerifyResponse|\NeutrinoAPISDK\DTOs\APIError|null
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \NeutrinoAPISDK\DTOs\EmailVerifyResponse|\NeutrinoAPISDK\DTOs\APIError|null $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
