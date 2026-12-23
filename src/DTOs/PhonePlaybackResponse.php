<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class PhonePlaybackResponse extends DTO
{
    #[Required]
    public bool $calling;

    #[Wire('number-valid'), Required]
    public bool $numberValid;
}
