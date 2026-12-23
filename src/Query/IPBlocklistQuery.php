<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class IPBlocklistQuery extends QueryParams
{
    #[Required]
    public string $ip;

    #[Wire('vpn-lookup')]
    public bool $vpnLookup;
}
