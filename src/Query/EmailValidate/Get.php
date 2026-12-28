<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Query\EmailValidate;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $email;

    #[Wire('fix-typos')]
    public bool $fixTypos;
}
