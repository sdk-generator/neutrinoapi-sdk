<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\IpBlocklist;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'ip',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'ip' => 'ip',
            'vpn-lookup' => 'vpnLookup',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'vpn-lookup' => 'vpnLookup',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'vpnLookup' => 'vpn-lookup',
    ];

    public string $ip;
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
