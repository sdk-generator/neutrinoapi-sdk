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

    #[\SDKGenerator\Runtime\Wire('from-type')]
    public string $fromType;
    #[\SDKGenerator\Runtime\Wire('from-value')]
    public string $fromValue;
    #[\SDKGenerator\Runtime\Wire('to-type')]
    public string $toType;

    public function __construct(string $fromType, string $fromValue, string $toType)
    {
        $this->fromType = $fromType;
        $this->fromValue = $fromValue;
        $this->toType = $toType;
        $this->validateLevel('request');
    }
}
