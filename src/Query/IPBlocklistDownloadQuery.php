<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\QueryParams;

final class IPBlocklistDownloadQuery extends QueryParams
{
    public bool $cidr;

    public string $format;

    #[Wire('include-vpn')]
    public bool $includeVpn;

    public bool $ip6;
}
