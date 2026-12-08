<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\GeocodeReverse;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'latitude',
        'longitude',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'language-code' => 'languageCode',
            'latitude' => 'latitude',
            'longitude' => 'longitude',
            'zoom' => 'zoom',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'language-code' => 'languageCode',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'languageCode' => 'language-code',
    ];

    public ?string $languageCode;
    public string $latitude;
    public string $longitude;
    public ?string $zoom;

    public function __construct(string $latitude, string $longitude, string|null|\SDKGenerator\Runtime\Omitted $languageCode = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $zoom = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($languageCode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->languageCode = $languageCode;
        }
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        if ($zoom !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->zoom = $zoom;
        }
        $this->validateLevel('request');
    }
}
