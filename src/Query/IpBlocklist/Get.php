<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query\IpBlocklist;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $ip;

    #[Wire('vpn-lookup')]
    public bool $vpnLookup;
}
