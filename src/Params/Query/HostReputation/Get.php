<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\HostReputation;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'host',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'host' => 'host',
            'list-rating' => 'listRating',
            'zones' => 'zones',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'list-rating' => 'listRating',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'listRating' => 'list-rating',
    ];

    protected const array VALIDATION = [
        'listRating' => [
            'format' => 'int32',
        ],
    ];

    public string $host;
    public ?int $listRating {
        set {
            $this->assigning('listRating', $value);
            $this->listRating = $value;
        }
    }
    public ?string $zones;

    public function __construct(string $host, int|null|\SDKGenerator\Runtime\Omitted $listRating = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $zones = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->host = $host;
        if ($listRating !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->listRating = $listRating;
        }
        if ($zones !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->zones = $zones;
        }
        $this->validateLevel('request');
    }
}
