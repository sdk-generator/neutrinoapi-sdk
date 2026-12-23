<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class BINLookupQuery extends QueryParams
{
    #[Wire('bin-number'), Required]
    public string $binNumber;

    #[Wire('customer-ip')]
    public string $customerIp;
}
