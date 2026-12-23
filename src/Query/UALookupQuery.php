<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class UALookupQuery extends QueryParams
{
    #[Wire('device-brand')]
    public string $deviceBrand;

    #[Wire('device-model')]
    public string $deviceModel;

    #[Required]
    public string $ua;

    #[Wire('ua-mobile')]
    public string $uaMobile;

    #[Wire('ua-platform')]
    public string $uaPlatform;

    #[Wire('ua-platform-version')]
    public string $uaPlatformVersion;

    #[Wire('ua-version')]
    public string $uaVersion;
}
