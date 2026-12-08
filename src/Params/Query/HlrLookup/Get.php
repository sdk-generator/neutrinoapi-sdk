<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\HlrLookup;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'number',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'country-code' => 'countryCode',
            'number' => 'number',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'country-code' => 'countryCode',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'countryCode' => 'country-code',
    ];

    public ?string $countryCode;
    public string $number;

    public function __construct(string $number, string|null|\SDKGenerator\Runtime\Omitted $countryCode = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($countryCode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->countryCode = $countryCode;
        }
        $this->number = $number;
        $this->validateLevel('request');
    }
}
