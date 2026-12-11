<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\BinLookup;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'binNumber',
    ];

    #[\SDKGenerator\Runtime\Wire('bin-number')]
    public string $binNumber;
    #[\SDKGenerator\Runtime\Wire('customer-ip')]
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
