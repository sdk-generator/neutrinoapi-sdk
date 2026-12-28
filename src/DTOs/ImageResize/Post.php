<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs\ImageResize;

use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Wire('bg-color')]
    public string $bgColor;

    public string $format;

    #[Format('int32')]
    public int $height;

    #[Wire('image-url'), Required]
    public string $imageUrl;

    #[Wire('resize-mode')]
    public string $resizeMode;

    #[Required, Format('int32')]
    public int $width;
}
