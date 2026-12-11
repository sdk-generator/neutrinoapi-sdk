<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\BinListDownload;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    #[\SDKGenerator\Runtime\Wire('include-8digit')]
    public ?bool $include8digit;
    #[\SDKGenerator\Runtime\Wire('include-iso3')]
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
