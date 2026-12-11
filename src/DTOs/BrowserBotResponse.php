<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

/**
 * BrowserBotResponse
 */
final class BrowserBotResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'content',
        'elements',
        'errorMessage',
        'execResults',
        'httpRedirectUrl',
        'httpStatusCode',
        'httpStatusMessage',
        'isError',
        'isHttpOk',
        'isHttpRedirect',
        'isSecure',
        'isTimeout',
        'languageCode',
        'loadTime',
        'mimeType',
        'responseHeaders',
        'securityDetails',
        'serverIp',
        'title',
        'url',
    ];

    protected const array VALIDATION = [
        'httpStatusCode' => [
            'format' => 'int32',
        ],
    ];

    /**
     * The complete raw, decompressed and decoded page content. Usually will be either HTML, JSON or XML
     */
    public string $content;
    /**
     * Array containing all the elements matching the supplied selector. <br>Each element object will contain the text content, HTML content and all current element attributes
     */
    public \TypedArray\StringArray $elements;
    /**
     * Contains the error message if an error has occurred ('is-error' will be true)
     */
    #[\SDKGenerator\Runtime\Wire('error-message')]
    public string $errorMessage;
    /**
     * If you executed any JavaScript this array holds the results as objects
     */
    #[\SDKGenerator\Runtime\Wire('exec-results')]
    public \TypedArray\StringArray $execResults;
    /**
     * The redirected URL if the URL responded with an HTTP redirect
     */
    #[\SDKGenerator\Runtime\Wire('http-redirect-url')]
    public string $httpRedirectUrl;
    /**
     * The HTTP status code the URL returned
     * Format: int32
     */
    #[\SDKGenerator\Runtime\Wire('http-status-code')]
    public int $httpStatusCode {
        set {
            $this->assigning('httpStatusCode', $value);
            $this->httpStatusCode = $value;
        }
    }
    /**
     * The HTTP status message the URL returned
     */
    #[\SDKGenerator\Runtime\Wire('http-status-message')]
    public string $httpStatusMessage;
    /**
     * True if an error has occurred loading the page. Check the 'error-message' field for details
     */
    #[\SDKGenerator\Runtime\Wire('is-error')]
    public bool $isError;
    /**
     * True if the HTTP status is OK (200)
     */
    #[\SDKGenerator\Runtime\Wire('is-http-ok')]
    public bool $isHttpOk;
    /**
     * True if the URL responded with an HTTP redirect
     */
    #[\SDKGenerator\Runtime\Wire('is-http-redirect')]
    public bool $isHttpRedirect;
    /**
     * True if the page is secured using TLS/SSL
     */
    #[\SDKGenerator\Runtime\Wire('is-secure')]
    public bool $isSecure;
    /**
     * True if a timeout occurred while loading the page. You can set the timeout with the request parameter 'timeout'
     */
    #[\SDKGenerator\Runtime\Wire('is-timeout')]
    public bool $isTimeout;
    /**
     * The ISO 2-letter language code of the page. Extracted from either the HTML document or via HTTP headers
     */
    #[\SDKGenerator\Runtime\Wire('language-code')]
    public string $languageCode;
    /**
     * The number of seconds taken to load the page (from initial request until DOM ready)
     * Format: double
     */
    #[\SDKGenerator\Runtime\Wire('load-time')]
    public float $loadTime;
    /**
     * The document MIME type
     */
    #[\SDKGenerator\Runtime\Wire('mime-type')]
    public string $mimeType;
    /**
     * Map containing all the HTTP response headers the URL responded with
     */
    #[\SDKGenerator\Runtime\Wire('response-headers')]
    public \NeutrinoAPISDK\DTOs\BrowserBotResponse\HeadersMap $responseHeaders;
    /**
     * Map containing details of the TLS/SSL setup
     */
    #[\SDKGenerator\Runtime\Wire('security-details')]
    public \NeutrinoAPISDK\DTOs\BrowserBotResponse\SecurityDetailsMap $securityDetails;
    /**
     * The HTTP servers IP address
     */
    #[\SDKGenerator\Runtime\Wire('server-ip')]
    public string $serverIp;
    /**
     * The document title
     */
    public string $title;
    /**
     * The page URL
     */
    public string $url;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'content' => is_string($value) ? $this->content = $value : parent::assignMember($name, $value),
            'elements' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->elements = $list : parent::assignMember($name, $value),
            'error-message' => is_string($value) ? $this->errorMessage = $value : parent::assignMember($name, $value),
            'exec-results' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->execResults = $list : parent::assignMember($name, $value),
            'http-redirect-url' => is_string($value) ? $this->httpRedirectUrl = $value : parent::assignMember($name, $value),
            'http-status-code' => is_int($value) ? $this->httpStatusCode = $value : parent::assignMember($name, $value),
            'http-status-message' => is_string($value) ? $this->httpStatusMessage = $value : parent::assignMember($name, $value),
            'is-error' => is_bool($value) ? $this->isError = $value : parent::assignMember($name, $value),
            'is-http-ok' => is_bool($value) ? $this->isHttpOk = $value : parent::assignMember($name, $value),
            'is-http-redirect' => is_bool($value) ? $this->isHttpRedirect = $value : parent::assignMember($name, $value),
            'is-secure' => is_bool($value) ? $this->isSecure = $value : parent::assignMember($name, $value),
            'is-timeout' => is_bool($value) ? $this->isTimeout = $value : parent::assignMember($name, $value),
            'language-code' => is_string($value) ? $this->languageCode = $value : parent::assignMember($name, $value),
            'load-time' => is_float($value) ? $this->loadTime = $value : parent::assignMember($name, $value),
            'mime-type' => is_string($value) ? $this->mimeType = $value : parent::assignMember($name, $value),
            'response-headers' => $value instanceof \stdClass ? $this->responseHeaders = new \NeutrinoAPISDK\DTOs\BrowserBotResponse\HeadersMap($value) : parent::assignMember($name, $value),
            'security-details' => $value instanceof \stdClass ? $this->securityDetails = new \NeutrinoAPISDK\DTOs\BrowserBotResponse\SecurityDetailsMap($value) : parent::assignMember($name, $value),
            'server-ip' => is_string($value) ? $this->serverIp = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'url' => is_string($value) ? $this->url = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
