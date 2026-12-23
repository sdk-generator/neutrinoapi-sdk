<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class IPProbeQuery extends QueryParams
{
    #[Required]
    public string $ip;
}
