<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs\ImageWatermark;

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

    #[Format('int32')]
    public int $opacity;

    public string $position;

    #[Wire('resize-mode')]
    public string $resizeMode;

    #[Wire('watermark-url'), Required]
    public string $watermarkUrl;

    #[Format('int32')]
    public int $width;
}
