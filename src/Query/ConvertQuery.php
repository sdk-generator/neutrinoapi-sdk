<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class ConvertQuery extends QueryParams
{
    #[Wire('from-type'), Required]
    public string $fromType;

    #[Wire('from-value'), Required]
    public string $fromValue;

    #[Wire('to-type'), Required]
    public string $toType;
}
