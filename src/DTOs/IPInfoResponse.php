<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \NeutrinoAPISDK\Collections\IPInfoResponseTimezone;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class IPInfoResponse extends DTO
{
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

    #[Wire('is-v4-mapped'), Required]
    public bool $isV4Mapped;

    #[Wire('is-v6'), Required]
    public bool $isV6;

    #[Required]
    public float $latitude;

    #[Required]
    public float $longitude;

    #[Required]
    public string $region;

    #[Wire('region-code'), Required]
    public string $regionCode;

    #[Required]
    public IPInfoResponseTimezone $timezone;

    #[Required]
    public bool $valid;
}
