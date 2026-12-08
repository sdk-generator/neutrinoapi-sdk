<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\PhoneValidate;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'number',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'country-code' => 'countryCode',
            'ip' => 'ip',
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
    public ?string $ip;
    public string $number;

    public function __construct(string $number, string|null|\SDKGenerator\Runtime\Omitted $countryCode = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ip = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($countryCode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->countryCode = $countryCode;
        }
        if ($ip !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ip = $ip;
        }
        $this->number = $number;
        $this->validateLevel('request');
    }
}
