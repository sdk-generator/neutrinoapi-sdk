<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\IpInfo;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'ip',
    ];

    public string $ip;
    #[\SDKGenerator\Runtime\Wire('reverse-lookup')]
    public ?bool $reverseLookup;

    public function __construct(string $ip, bool|null|\SDKGenerator\Runtime\Omitted $reverseLookup = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->ip = $ip;
        if ($reverseLookup !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->reverseLookup = $reverseLookup;
        }
        $this->validateLevel('request');
    }
}
