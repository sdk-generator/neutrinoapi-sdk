<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Bodies\Form\QrCode;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    public const array REQUIRED_FIELDS = [
        'content',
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
     * The QR code background color
     */
    #[\SDKGenerator\Runtime\Wire('bg-color')]
    public string $bgColor;
    /**
     * The content to encode into the QR code (e.g. a URL or a phone number)
     */
    public string $content;
    /**
     * The QR code foreground color
     */
    #[\SDKGenerator\Runtime\Wire('fg-color')]
    public string $fgColor;
    /**
     * The height of the QR code (in px)
     * Format: int32
     */
    public int $height {
        set {
            $this->assigning('height', $value);
            $this->height = $value;
        }
    }
    /**
     * The width of the QR code (in px)
     * Format: int32
     */
    public int $width {
        set {
            $this->assigning('width', $value);
            $this->width = $value;
        }
    }
}
