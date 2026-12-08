<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\IpProbe;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'ip',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'ip' => 'ip',
        ],
    ];

    public string $ip;

    public function __construct(string $ip)
    {
        $this->ip = $ip;
        $this->validateLevel('request');
    }
}
