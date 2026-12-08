<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\UaLookup;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'ua',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'device-brand' => 'deviceBrand',
            'device-model' => 'deviceModel',
            'ua' => 'ua',
            'ua-mobile' => 'uaMobile',
            'ua-platform' => 'uaPlatform',
            'ua-platform-version' => 'uaPlatformVersion',
            'ua-version' => 'uaVersion',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'device-brand' => 'deviceBrand',
        'device-model' => 'deviceModel',
        'ua-mobile' => 'uaMobile',
        'ua-platform' => 'uaPlatform',
        'ua-platform-version' => 'uaPlatformVersion',
        'ua-version' => 'uaVersion',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'deviceBrand' => 'device-brand',
        'deviceModel' => 'device-model',
        'uaMobile' => 'ua-mobile',
        'uaPlatform' => 'ua-platform',
        'uaPlatformVersion' => 'ua-platform-version',
        'uaVersion' => 'ua-version',
    ];

    public ?string $deviceBrand;
    public ?string $deviceModel;
    public string $ua;
    public ?string $uaMobile;
    public ?string $uaPlatform;
    public ?string $uaPlatformVersion;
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
