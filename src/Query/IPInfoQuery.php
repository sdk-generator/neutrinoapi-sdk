<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class IPInfoQuery extends QueryParams
{
    #[Required]
    public string $ip;

    #[Wire('reverse-lookup')]
    public bool $reverseLookup;
}
