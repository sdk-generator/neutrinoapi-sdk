<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\UaLookup;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'ua',
    ];

    #[\SDKGenerator\Runtime\Wire('device-brand')]
    public ?string $deviceBrand;
    #[\SDKGenerator\Runtime\Wire('device-model')]
    public ?string $deviceModel;
    public string $ua;
    #[\SDKGenerator\Runtime\Wire('ua-mobile')]
    public ?string $uaMobile;
    #[\SDKGenerator\Runtime\Wire('ua-platform')]
    public ?string $uaPlatform;
    #[\SDKGenerator\Runtime\Wire('ua-platform-version')]
    public ?string $uaPlatformVersion;
    #[\SDKGenerator\Runtime\Wire('ua-version')]
    public ?string $uaVersion;

    public function __construct(string $ua, string|null|\SDKGenerator\Runtime\Omitted $deviceBrand = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $deviceModel = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $uaMobile = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $uaPlatform = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $uaPlatformVersion = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $uaVersion = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($deviceBrand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->deviceBrand = $deviceBrand;
        }
        if ($deviceModel !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->deviceModel = $deviceModel;
        }
        $this->ua = $ua;
        if ($uaMobile !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->uaMobile = $uaMobile;
        }
        if ($uaPlatform !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->uaPlatform = $uaPlatform;
        }
        if ($uaPlatformVersion !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->uaPlatformVersion = $uaPlatformVersion;
        }
        if ($uaVersion !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->uaVersion = $uaVersion;
        }
        $this->validateLevel('request');
    }
}
