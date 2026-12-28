<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class ConvertResponse extends DTO
{
    #[Wire('from-type'), Required]
    public string $fromType;

    #[Wire('from-value'), Required]
    public string $fromValue;

    #[Required]
    public string $result;

    #[Wire('result-float'), Required]
    public float $resultFloat;

    #[Wire('to-type'), Required]
    public string $toType;

    #[Required]
    public bool $valid;
}
