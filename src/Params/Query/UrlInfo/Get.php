<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\UrlInfo;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'url',
    ];

    protected const array VALIDATION = [
        'retry' => [
            'format' => 'int32',
        ],
        'timeout' => [
            'format' => 'int32',
        ],
    ];

    #[\SDKGenerator\Runtime\Wire('fetch-content')]
    public ?bool $fetchContent;
    #[\SDKGenerator\Runtime\Wire('ignore-certificate-errors')]
    public ?bool $ignoreCertificateErrors;
    public ?int $retry {
        set {
            $this->assigning('retry', $value);
            $this->retry = $value;
        }
    }
    public ?int $timeout {
        set {
            $this->assigning('timeout', $value);
            $this->timeout = $value;
        }
    }
    public string $url;

    public function __construct(string $url, bool|null|\SDKGenerator\Runtime\Omitted $fetchContent = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $ignoreCertificateErrors = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $retry = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $timeout = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($fetchContent !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->fetchContent = $fetchContent;
        }
        if ($ignoreCertificateErrors !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ignoreCertificateErrors = $ignoreCertificateErrors;
        }
        if ($retry !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->retry = $retry;
        }
        if ($timeout !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->timeout = $timeout;
        }
        $this->url = $url;
        $this->validateLevel('request');
    }
}
