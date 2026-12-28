<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class EmailVerifyResponse extends DTO
{
    #[Required]
    public string $domain;

    #[Wire('domain-error'), Required]
    public bool $domainError;

    #[Required]
    public string $email;

    #[Wire('is-catch-all'), Required]
    public bool $isCatchAll;

    #[Wire('is-deferred'), Required]
    public bool $isDeferred;

    #[Wire('is-disposable'), Required]
    public bool $isDisposable;

    #[Wire('is-freemail'), Required]
    public bool $isFreemail;

    #[Wire('is-personal'), Required]
    public bool $isPersonal;

    #[Required]
    public string $provider;

    #[Wire('smtp-response'), Required]
    public string $smtpResponse;

    #[Wire('smtp-status'), Required]
    public string $smtpStatus;

    #[Wire('syntax-error'), Required]
    public bool $syntaxError;

    #[Wire('typos-fixed'), Required]
    public bool $typosFixed;

    #[Required]
    public bool $valid;

    #[Required]
    public bool $verified;
}
