<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs\HtmlClean;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public string $content;

    #[Wire('output-type'), Required]
    public string $outputType;
}
