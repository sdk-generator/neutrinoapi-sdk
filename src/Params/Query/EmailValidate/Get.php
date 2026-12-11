<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Params\Query\EmailValidate;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'email',
    ];

    public string $email;
    #[\SDKGenerator\Runtime\Wire('fix-typos')]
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
