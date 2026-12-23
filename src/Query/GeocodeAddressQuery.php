<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\QueryParams;

final class GeocodeAddressQuery extends QueryParams
{
    public string $address;

    public string $city;

    #[Wire('country-code')]
    public string $countryCode;

    public string $county;

    #[Wire('fuzzy-search')]
    public bool $fuzzySearch;

    #[Wire('house-number')]
    public string $houseNumber;

    #[Wire('language-code')]
    public string $languageCode;

    #[Wire('postal-code')]
    public string $postalCode;

    public string $state;

    public string $street;
}
