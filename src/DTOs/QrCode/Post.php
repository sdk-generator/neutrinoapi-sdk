<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs\QrCode;

use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Wire('bg-color')]
    public string $bgColor;

    #[Required]
    public string $content;

    #[Wire('fg-color')]
    public string $fgColor;

    #[Format('int32')]
    public int $height;

    #[Format('int32')]
    public int $width;
}
