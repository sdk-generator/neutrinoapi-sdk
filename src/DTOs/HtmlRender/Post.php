<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs\HtmlRender;

use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public string $content;

    public string $css;

    #[Format('int32')]
    public int $delay;

    public string $footer;

    public string $format;

    public bool $grayscale;

    public string $header;

    #[Wire('ignore-certificate-errors')]
    public bool $ignoreCertificateErrors;

    #[Wire('image-height'), Format('int32')]
    public int $imageHeight;

    #[Wire('image-width'), Format('int32')]
    public int $imageWidth;

    public bool $landscape;

    public float $margin;

    #[Wire('margin-bottom')]
    public float $marginBottom;

    #[Wire('margin-left')]
    public float $marginLeft;

    #[Wire('margin-right')]
    public float $marginRight;

    #[Wire('margin-top')]
    public float $marginTop;

    #[Wire('page-height')]
    public float $pageHeight;

    #[Wire('page-size')]
    public string $pageSize;

    #[Wire('page-width')]
    public float $pageWidth;

    #[Format('int32')]
    public int $timeout;

    public string $title;

    public float $zoom;
}
