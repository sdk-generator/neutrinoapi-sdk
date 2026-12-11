<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Bodies\Form\HtmlRender;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    public const array REQUIRED_FIELDS = [
        'content',
    ];

    protected const array VALIDATION = [
        'delay' => [
            'format' => 'int32',
        ],
        'imageHeight' => [
            'format' => 'int32',
        ],
        'imageWidth' => [
            'format' => 'int32',
        ],
        'timeout' => [
            'format' => 'int32',
        ],
    ];

    /**
     * The HTML content. This can be either a URL to load from, a file upload (multipart/form-data) or an HTML content string
     */
    public string $content;
    /**
     * Inject custom CSS into the HTML. e.g. 'body { background-color: red;}'
     */
    public string $css;
    /**
     * Number of seconds to wait before rendering the page (can be useful for pages with animations etc)
     * Format: int32
     */
    public int $delay {
        set {
            $this->assigning('delay', $value);
            $this->delay = $value;
        }
    }
    /**
     * The footer HTML to insert into each page. The following dynamic tags are supported: {date}, {title}, {url}, {pageNumber}, {totalPages}
     */
    public string $footer;
    /**
     * Which format to output, available options are: PDF, PNG, JPG
     */
    public string $format;
    /**
     * Render the final document in grayscale
     */
    public bool $grayscale;
    /**
     * The header HTML to insert into each page. The following dynamic tags are supported: {date}, {title}, {url}, {pageNumber}, {totalPages}
     */
    public string $header;
    /**
     * Ignore any TLS/SSL certificate errors
     */
    #[\SDKGenerator\Runtime\Wire('ignore-certificate-errors')]
    public bool $ignoreCertificateErrors;
    /**
     * If rendering to an image format (PNG or JPG) use this image height (in pixels). The default is automatic which dynamically sets the image height based on the content
     * Format: int32
     */
    #[\SDKGenerator\Runtime\Wire('image-height')]
    public int $imageHeight {
        set {
            $this->assigning('imageHeight', $value);
            $this->imageHeight = $value;
        }
    }
    /**
     * If rendering to an image format (PNG or JPG) use this image width (in pixels)
     * Format: int32
     */
    #[\SDKGenerator\Runtime\Wire('image-width')]
    public int $imageWidth {
        set {
            $this->assigning('imageWidth', $value);
            $this->imageWidth = $value;
        }
    }
    /**
     * Set the document to landscape orientation
     */
    public bool $landscape;
    /**
     * The document margin (in mm)
     * Format: double
     */
    public float $margin;
    /**
     * The document bottom margin (in mm)
     * Format: double
     */
    #[\SDKGenerator\Runtime\Wire('margin-bottom')]
    public float $marginBottom;
    /**
     * The document left margin (in mm)
     * Format: double
     */
    #[\SDKGenerator\Runtime\Wire('margin-left')]
    public float $marginLeft;
    /**
     * The document right margin (in mm)
     * Format: double
     */
    #[\SDKGenerator\Runtime\Wire('margin-right')]
    public float $marginRight;
    /**
     * The document top margin (in mm)
     * Format: double
     */
    #[\SDKGenerator\Runtime\Wire('margin-top')]
    public float $marginTop;
    /**
     * Set the PDF page height explicitly (in mm)
     * Format: double
     */
    #[\SDKGenerator\Runtime\Wire('page-height')]
    public float $pageHeight;
    /**
     * Set the document page size, can be one of: A0 - A9, B0 - B10, Comm10E, DLE or Letter
     */
    #[\SDKGenerator\Runtime\Wire('page-size')]
    public string $pageSize;
    /**
     * Set the PDF page width explicitly (in mm)
     * Format: double
     */
    #[\SDKGenerator\Runtime\Wire('page-width')]
    public float $pageWidth;
    /**
     * Timeout in seconds. Give up if still trying to load the HTML content after this number of seconds
     * Format: int32
     */
    public int $timeout {
        set {
            $this->assigning('timeout', $value);
            $this->timeout = $value;
        }
    }
    /**
     * The document title
     */
    public string $title;
    /**
     * Set the zoom factor when rendering the page (2.0 for double size, 0.5 for half size)
     * Format: double
     */
    public float $zoom;
}
