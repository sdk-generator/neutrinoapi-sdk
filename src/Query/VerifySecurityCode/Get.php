<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query\VerifySecurityCode;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Wire('limit-by')]
    public string $limitBy;

    #[Wire('security-code'), Required]
    public string $securityCode;
}
