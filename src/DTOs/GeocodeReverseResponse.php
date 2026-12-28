<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \NeutrinoAPISDK\Collections\{StringMap, Strings};
use \NeutrinoAPISDK\Collections\GeocodeReverseResponse\Timezone;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class GeocodeReverseResponse extends DTO
{
    #[Required]
    public string $address;

    #[Wire('address-components'), Required]
    public StringMap $addressComponents;

    #[Required]
    public string $city;

    #[Required]
    public string $country;

    #[Wire('country-code'), Required]
    public string $countryCode;

    #[Wire('country-code3'), Required]
    public string $countryCode3;

    #[Wire('currency-code'), Required]
    public string $currencyCode;

    #[Required]
    public bool $found;

    #[Required]
    public float $latitude;

    #[Wire('location-tags'), Required]
    public Strings $locationTags;

    #[Wire('location-type'), Required]
    public string $locationType;

    #[Required]
    public float $longitude;

    #[Wire('postal-address'), Required]
    public string $postalAddress;

    #[Wire('postal-code'), Required]
    public string $postalCode;

    #[Wire('region-code'), Required]
    public string $regionCode;

    #[Required]
    public string $state;

    #[Required]
    public Timezone $timezone;
}
