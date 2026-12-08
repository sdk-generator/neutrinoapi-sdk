<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\VerifySecurityCode;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'securityCode',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'limit-by' => 'limitBy',
            'security-code' => 'securityCode',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'limit-by' => 'limitBy',
        'security-code' => 'securityCode',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'limitBy' => 'limit-by',
        'securityCode' => 'security-code',
    ];

    public ?string $limitBy;
    public string $securityCode;

    public function __construct(string $securityCode, string|null|\SDKGenerator\Runtime\Omitted $limitBy = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($limitBy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limitBy = $limitBy;
        }
        $this->securityCode = $securityCode;
        $this->validateLevel('request');
    }
}
