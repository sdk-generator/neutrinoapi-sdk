<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class EmailValidateResponse extends DTO
{
    #[Required]
    public string $domain;

    #[Wire('domain-error'), Required]
    public bool $domainError;

    #[Required]
    public string $email;

    #[Wire('is-disposable'), Required]
    public bool $isDisposable;

    #[Wire('is-freemail'), Required]
    public bool $isFreemail;

    #[Wire('is-personal'), Required]
    public bool $isPersonal;

    #[Required]
    public string $provider;

    #[Wire('syntax-error'), Required]
    public bool $syntaxError;

    #[Wire('typos-fixed'), Required]
    public bool $typosFixed;

    #[Required]
    public bool $valid;
}
