<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class APIError extends DTO
{
    #[Required, Format('int32')]
    public int $apiError;

    #[Required]
    public string $apiErrorMsg;
}
