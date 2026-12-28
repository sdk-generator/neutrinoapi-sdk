<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query\HostReputation;

use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $host;

    #[Wire('list-rating'), Format('int32')]
    public int $listRating;

    public string $zones;
}
