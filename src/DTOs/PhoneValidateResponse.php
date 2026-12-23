<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class PhoneValidateResponse extends DTO
{
    #[Required]
    public string $country;

    #[Wire('country-code'), Required]
    public string $countryCode;

    #[Wire('country-code3'), Required]
    public string $countryCode3;

    #[Wire('currency-code'), Required]
    public string $currencyCode;

    #[Wire('international-calling-code'), Required]
    public string $internationalCallingCode;

    #[Wire('international-number'), Required]
    public string $internationalNumber;

    #[Wire('is-mobile'), Required]
    public bool $isMobile;

    #[Wire('local-number'), Required]
    public string $localNumber;

    #[Required]
    public string $location;

    #[Wire('prefix-network'), Required]
    public string $prefixNetwork;

    #[Required]
    public string $type;

    #[Required]
    public bool $valid;
}
