<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class PhoneVerifyResponse extends DTO
{
    #[Required]
    public bool $calling;

    #[Wire('number-valid'), Required]
    public bool $numberValid;

    #[Wire('security-code'), Required]
    public string $securityCode;
}
