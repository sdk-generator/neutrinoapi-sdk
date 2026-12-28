<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query\HlrLookup;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Wire('country-code')]
    public string $countryCode;

    #[Required]
    public string $number;
}
