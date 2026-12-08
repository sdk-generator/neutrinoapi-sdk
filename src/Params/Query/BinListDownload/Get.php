<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\BinListDownload;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'include-8digit' => 'include8digit',
            'include-iso3' => 'includeIso3',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'include-8digit' => 'include8digit',
        'include-iso3' => 'includeIso3',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'include8digit' => 'include-8digit',
        'includeIso3' => 'include-iso3',
    ];

    public ?bool $include8digit;
    public ?bool $includeIso3;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $include8digit = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $includeIso3 = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($include8digit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include8digit = $include8digit;
        }
        if ($includeIso3 !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->includeIso3 = $includeIso3;
        }
        $this->validateLevel('request');
    }
}
