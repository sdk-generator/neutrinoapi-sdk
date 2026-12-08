<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\BinLookup;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'binNumber',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'bin-number' => 'binNumber',
            'customer-ip' => 'customerIp',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'bin-number' => 'binNumber',
        'customer-ip' => 'customerIp',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'binNumber' => 'bin-number',
        'customerIp' => 'customer-ip',
    ];

    public string $binNumber;
    public ?string $customerIp;

    public function __construct(string $binNumber, string|null|\SDKGenerator\Runtime\Omitted $customerIp = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->binNumber = $binNumber;
        if ($customerIp !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->customerIp = $customerIp;
        }
        $this->validateLevel('request');
    }
}
