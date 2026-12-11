<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\HostReputation;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'host',
    ];

    protected const array VALIDATION = [
        'listRating' => [
            'format' => 'int32',
        ],
    ];

    public string $host;
    #[\SDKGenerator\Runtime\Wire('list-rating')]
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
