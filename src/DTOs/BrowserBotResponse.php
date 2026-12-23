<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \NeutrinoAPISDK\Collections\{StringMap, Strings};
use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Models\DTO;

final class BrowserBotResponse extends DTO
{
    #[Required]
    public string $content;

    #[Required]
    public Strings $elements;

    #[Wire('error-message'), Required]
    public string $errorMessage;

    #[Wire('exec-results'), Required]
    public Strings $execResults;

    #[Wire('http-redirect-url'), Required]
    public string $httpRedirectUrl;

    #[Wire('http-status-code'), Required, Format('int32')]
    public int $httpStatusCode;

    #[Wire('http-status-message'), Required]
    public string $httpStatusMessage;

    #[Wire('is-error'), Required]
    public bool $isError;

    #[Wire('is-http-ok'), Required]
    public bool $isHttpOk;

    #[Wire('is-http-redirect'), Required]
    public bool $isHttpRedirect;

    #[Wire('is-secure'), Required]
    public bool $isSecure;

    #[Wire('is-timeout'), Required]
    public bool $isTimeout;

    #[Wire('language-code'), Required]
    public string $languageCode;

    #[Wire('load-time'), Required]
    public float $loadTime;

    #[Wire('mime-type'), Required]
    public string $mimeType;

    #[Wire('response-headers'), Required]
    public StringMap $responseHeaders;

    #[Wire('security-details'), Required]
    public StringMap $securityDetails;

    #[Wire('server-ip'), Required]
    public string $serverIp;

    #[Required]
    public string $title;

    #[Required]
    public string $url;
}
