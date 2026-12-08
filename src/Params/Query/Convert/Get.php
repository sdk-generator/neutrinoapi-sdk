<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\Convert;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'fromType',
        'fromValue',
        'toType',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'from-type' => 'fromType',
            'from-value' => 'fromValue',
            'to-type' => 'toType',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'from-type' => 'fromType',
        'from-value' => 'fromValue',
        'to-type' => 'toType',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'fromType' => 'from-type',
        'fromValue' => 'from-value',
        'toType' => 'to-type',
    ];

    public string $fromType;
    public string $fromValue;
    public string $toType;

    public function __construct(string $fromType, string $fromValue, string $toType)
    {
        $this->fromType = $fromType;
        $this->fromValue = $fromValue;
        $this->toType = $toType;
        $this->validateLevel('request');
    }
}
