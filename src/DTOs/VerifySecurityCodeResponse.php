<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VerifySecurityCodeResponse extends DTO
{
    #[Required]
    public bool $verified;
}
