<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \NeutrinoAPISDK\Collections\Strings;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class BINLookupResponse extends DTO
{
    #[Wire('bin-number'), Required]
    public string $binNumber;

    #[Wire('card-brand'), Required]
    public string $cardBrand;

    #[Wire('card-category'), Required]
    public string $cardCategory;

    #[Wire('card-type'), Required]
    public string $cardType;

    #[Required]
    public string $country;

    #[Wire('country-code'), Required]
    public string $countryCode;

    #[Wire('country-code3'), Required]
    public string $countryCode3;

    #[Wire('currency-code'), Required]
    public string $currencyCode;

    #[Wire('ip-blocklisted'), Required]
    public bool $ipBlocklisted;

    #[Wire('ip-blocklists'), Required]
    public Strings $ipBlocklists;

    #[Wire('ip-city'), Required]
    public string $ipCity;

    #[Wire('ip-country'), Required]
    public string $ipCountry;

    #[Wire('ip-country-code'), Required]
    public string $ipCountryCode;

    #[Wire('ip-country-code3'), Required]
    public string $ipCountryCode3;

    #[Wire('ip-matches-bin'), Required]
    public bool $ipMatchesBin;

    #[Wire('ip-region'), Required]
    public string $ipRegion;

    #[Wire('is-commercial'), Required]
    public bool $isCommercial;

    #[Wire('is-prepaid'), Required]
    public bool $isPrepaid;

    #[Required]
    public string $issuer;

    #[Wire('issuer-phone'), Required]
    public string $issuerPhone;

    #[Wire('issuer-website'), Required]
    public string $issuerWebsite;

    #[Required]
    public bool $valid;
}
