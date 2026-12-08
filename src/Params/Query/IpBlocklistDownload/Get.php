<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\IpBlocklistDownload;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'cidr' => 'cidr',
            'format' => 'format',
            'include-vpn' => 'includeVpn',
            'ip6' => 'ip6',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'include-vpn' => 'includeVpn',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'includeVpn' => 'include-vpn',
    ];

    public ?bool $cidr;
    public ?string $format;
    public ?bool $includeVpn;
    public ?bool $ip6;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $cidr = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $format = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $includeVpn = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $ip6 = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($cidr !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->cidr = $cidr;
        }
        if ($format !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->format = $format;
        }
        if ($includeVpn !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->includeVpn = $includeVpn;
        }
        if ($ip6 !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ip6 = $ip6;
        }
        $this->validateLevel('request');
    }
}
