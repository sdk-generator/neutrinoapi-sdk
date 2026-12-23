<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class VerifySecurityCodeQuery extends QueryParams
{
    #[Wire('limit-by')]
    public string $limitBy;

    #[Wire('security-code'), Required]
    public string $securityCode;
}
