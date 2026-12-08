<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\IpInfo;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'ip',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'ip' => 'ip',
            'reverse-lookup' => 'reverseLookup',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'reverse-lookup' => 'reverseLookup',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'reverseLookup' => 'reverse-lookup',
    ];

    public string $ip;
    public ?bool $reverseLookup;

    public function __construct(string $ip, bool|null|\SDKGenerator\Runtime\Omitted $reverseLookup = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->ip = $ip;
        if ($reverseLookup !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->reverseLookup = $reverseLookup;
        }
        $this->validateLevel('request');
    }
}
