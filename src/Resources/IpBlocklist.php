<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Resources;

final class IpBlocklist extends \NeutrinoAPISDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/ip-blocklist',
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
                'type' => '\\NeutrinoAPISDK\\DTOs\\IP\\Blocklist\\Response',
                'schemaNullable' => false,
            ],
            'default' => [
                'type' => '\\NeutrinoAPISDK\\DTOs\\APIError',
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * IP Blocklist
     *
     * The IP Blocklist API will detect potentially malicious or dangerous IP addresses
     */
    public function get(?\NeutrinoAPISDK\Params\Query\IpBlocklist\Get $query = null): \NeutrinoAPISDK\DTOs\IP\Blocklist\Response|\NeutrinoAPISDK\DTOs\APIError|null
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \NeutrinoAPISDK\DTOs\IP\Blocklist\Response|\NeutrinoAPISDK\DTOs\APIError|null $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
