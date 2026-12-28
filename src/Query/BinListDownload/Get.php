<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query\BinListDownload;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Wire('include-8digit')]
    public bool $include8digit;

    #[Wire('include-iso3')]
    public bool $includeIso3;
}
