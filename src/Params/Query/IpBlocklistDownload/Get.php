<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\IpBlocklistDownload;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public ?bool $cidr;
    public ?string $format;
    #[\SDKGenerator\Runtime\Wire('include-vpn')]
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
