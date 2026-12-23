<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTO;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class HTMLCleanBody extends DTO
{
    #[Required]
    public string $content;

    #[Wire('output-type'), Required]
    public string $outputType;
}
