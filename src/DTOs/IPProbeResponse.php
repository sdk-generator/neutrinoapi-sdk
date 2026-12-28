<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \NeutrinoAPISDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Models\DTO;

final class IPProbeResponse extends DTO
{
    #[Wire('as-age'), Required, Format('int32')]
    public int $asAge;

    #[Wire('as-cidr'), Required]
    public string $asCidr;

    #[Wire('as-country-code'), Required]
    public string $asCountryCode;

    #[Wire('as-country-code3'), Required]
    public string $asCountryCode3;

    #[Wire('as-description'), Required]
    public string $asDescription;

    #[Wire('as-domains'), Required]
    public Strings $asDomains;

    #[Required]
    public string $asn;

    #[Required]
    public string $city;

    #[Wire('continent-code'), Required]
    public string $continentCode;

    #[Required]
    public string $country;

    #[Wire('country-code'), Required]
    public string $countryCode;

    #[Wire('country-code3'), Required]
    public string $countryCode3;

    #[Wire('currency-code'), Required]
    public string $currencyCode;

    #[Wire('host-domain'), Required]
    public string $hostDomain;

    #[Required]
    public string $hostname;

    #[Required]
    public string $ip;

    #[Wire('is-bogon'), Required]
    public bool $isBogon;

    #[Wire('is-hosting'), Required]
    public bool $isHosting;

    #[Wire('is-isp'), Required]
    public bool $isIsp;

    #[Wire('is-proxy'), Required]
    public bool $isProxy;

    #[Wire('is-v4-mapped'), Required]
    public bool $isV4Mapped;

    #[Wire('is-v6'), Required]
    public bool $isV6;

    #[Wire('is-vpn'), Required]
    public bool $isVpn;

    #[Wire('provider-description'), Required]
    public string $providerDescription;

    #[Wire('provider-domain'), Required]
    public string $providerDomain;

    #[Wire('provider-type'), Required]
    public string $providerType;

    #[Wire('provider-website'), Required]
    public string $providerWebsite;

    #[Required]
    public string $region;

    #[Wire('region-code'), Required]
    public string $regionCode;

    #[Required]
    public bool $valid;

    #[Wire('vpn-domain'), Required]
    public string $vpnDomain;
}
