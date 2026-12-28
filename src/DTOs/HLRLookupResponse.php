<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class HLRLookupResponse extends DTO
{
    #[Required]
    public string $country;

    #[Wire('country-code'), Required]
    public string $countryCode;

    #[Wire('country-code3'), Required]
    public string $countryCode3;

    #[Wire('currency-code'), Required]
    public string $currencyCode;

    #[Wire('current-network'), Required]
    public string $currentNetwork;

    #[Wire('hlr-status'), Required]
    public string $hlrStatus;

    #[Wire('hlr-valid'), Required]
    public bool $hlrValid;

    #[Required]
    public string $imsi;

    #[Wire('international-calling-code'), Required]
    public string $internationalCallingCode;

    #[Wire('international-number'), Required]
    public string $internationalNumber;

    #[Wire('is-mobile'), Required]
    public bool $isMobile;

    #[Wire('is-ported'), Required]
    public bool $isPorted;

    #[Wire('is-roaming'), Required]
    public bool $isRoaming;

    #[Wire('local-number'), Required]
    public string $localNumber;

    #[Required]
    public string $location;

    #[Required]
    public string $mcc;

    #[Required]
    public string $mnc;

    #[Required]
    public string $msc;

    #[Required]
    public string $msin;

    #[Wire('number-type'), Required]
    public string $numberType;

    #[Wire('number-valid'), Required]
    public bool $numberValid;

    #[Wire('origin-network'), Required]
    public string $originNetwork;

    #[Wire('ported-network'), Required]
    public string $portedNetwork;

    #[Wire('roaming-country-code'), Required]
    public string $roamingCountryCode;
}
