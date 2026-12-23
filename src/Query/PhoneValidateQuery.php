<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class PhoneValidateQuery extends QueryParams
{
    #[Wire('country-code')]
    public string $countryCode;

    public string $ip;

    #[Required]
    public string $number;
}
