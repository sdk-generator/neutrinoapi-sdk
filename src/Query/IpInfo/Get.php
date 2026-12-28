<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query\IpInfo;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $ip;

    #[Wire('reverse-lookup')]
    public bool $reverseLookup;
}
