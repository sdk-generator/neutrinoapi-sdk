<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query\IpProbe;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $ip;
}
