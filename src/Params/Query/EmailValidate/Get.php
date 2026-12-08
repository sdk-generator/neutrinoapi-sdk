<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\EmailValidate;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'email',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'email' => 'email',
            'fix-typos' => 'fixTypos',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'fix-typos' => 'fixTypos',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'fixTypos' => 'fix-typos',
    ];

    public string $email;
    public ?bool $fixTypos;

    public function __construct(string $email, bool|null|\SDKGenerator\Runtime\Omitted $fixTypos = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->email = $email;
        if ($fixTypos !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->fixTypos = $fixTypos;
        }
        $this->validateLevel('request');
    }
}
