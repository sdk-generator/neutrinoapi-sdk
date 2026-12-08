<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\UrlInfo;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'url',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'fetch-content' => 'fetchContent',
            'ignore-certificate-errors' => 'ignoreCertificateErrors',
            'retry' => 'retry',
            'timeout' => 'timeout',
            'url' => 'url',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'fetch-content' => 'fetchContent',
        'ignore-certificate-errors' => 'ignoreCertificateErrors',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'fetchContent' => 'fetch-content',
        'ignoreCertificateErrors' => 'ignore-certificate-errors',
    ];

    protected const array VALIDATION = [
        'retry' => [
            'format' => 'int32',
        ],
        'timeout' => [
            'format' => 'int32',
        ],
    ];

    public ?bool $fetchContent;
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
