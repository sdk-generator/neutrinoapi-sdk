<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Bodies\Form\ImageResize;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    public const array REQUIRED_FIELDS = [
        'imageUrl',
        'width',
    ];

    protected const array VALIDATION = [
        'height' => [
            'format' => 'int32',
        ],
        'width' => [
            'format' => 'int32',
        ],
    ];

    /**
     * The image background color in hexadecimal notation (e.g. #0000ff). For PNG output the special value of 'transparent' can also be used. For JPG output the default is black (#000000)
     */
    #[\SDKGenerator\Runtime\Wire('bg-color')]
    public string $bgColor;
    /**
     * The output image format, can be either png or jpg
     */
    public string $format;
    /**
     * The height to resize to (in px). If you don't set this field then the height will be automatic based on the requested width and image aspect ratio
     * Format: int32
     */
    public int $height {
        set {
            $this->assigning('height', $value);
            $this->height = $value;
        }
    }
    /**
     * The URL or Base64 encoded Data URL for the source image. You can also upload an image file directly using multipart/form-data
     */
    #[\SDKGenerator\Runtime\Wire('image-url')]
    public string $imageUrl;
    /**
     * The resize mode to use, we support 3 main resizing modes: <ul> <li><b>scale</b><br>Resize to within the width and height specified while preserving aspect ratio. In this mode the width or height will be automatically adjusted to fit the aspect ratio</li> <li><b>pad</b><br>Resize to exactly the width and height specified while preserving aspect ratio and pad any space left over. Any padded space will be filled in with the 'bg-color' value</li> <li><b>crop</b><br>Resize to exactly the width and height specified while preserving aspect ratio and crop any space which fall outside the area. The cropping window is centered on the original image</li> </ul>
     */
    #[\SDKGenerator\Runtime\Wire('resize-mode')]
    public string $resizeMode;
    /**
     * The width to resize to (in px)
     * Format: int32
     */
    public int $width {
        set {
            $this->assigning('width', $value);
            $this->width = $value;
        }
    }
}
