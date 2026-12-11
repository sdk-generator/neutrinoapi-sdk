<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\VerifySecurityCode;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'securityCode',
    ];

    #[\SDKGenerator\Runtime\Wire('limit-by')]
    public ?string $limitBy;
    #[\SDKGenerator\Runtime\Wire('security-code')]
    public string $securityCode;

    public function __construct(string $securityCode, string|null|\SDKGenerator\Runtime\Omitted $limitBy = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($limitBy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limitBy = $limitBy;
        }
        $this->securityCode = $securityCode;
        $this->validateLevel('request');
    }
}
