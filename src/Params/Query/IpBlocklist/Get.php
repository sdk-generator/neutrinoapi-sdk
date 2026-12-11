<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\IpBlocklist;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'ip',
    ];

    public string $ip;
    #[\SDKGenerator\Runtime\Wire('vpn-lookup')]
    public ?bool $vpnLookup;

    public function __construct(string $ip, bool|null|\SDKGenerator\Runtime\Omitted $vpnLookup = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->ip = $ip;
        if ($vpnLookup !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->vpnLookup = $vpnLookup;
        }
        $this->validateLevel('request');
    }
}
