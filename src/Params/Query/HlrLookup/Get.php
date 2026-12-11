<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\HlrLookup;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'number',
    ];

    #[\SDKGenerator\Runtime\Wire('country-code')]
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
