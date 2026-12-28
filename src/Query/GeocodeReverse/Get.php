<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query\GeocodeReverse;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Wire('language-code')]
    public string $languageCode;

    #[Required]
    public string $latitude;

    #[Required]
    public string $longitude;

    public string $zoom;
}
