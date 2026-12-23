<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class SMSVerifyResponse extends DTO
{
    #[Wire('number-valid'), Required]
    public bool $numberValid;

    #[Wire('security-code'), Required]
    public string $securityCode;

    #[Required]
    public bool $sent;
}
