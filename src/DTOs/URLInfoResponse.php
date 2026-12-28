<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \NeutrinoAPISDK\Collections\StringMap;
use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Models\DTO;

final class URLInfoResponse extends DTO
{
    #[Required]
    public string $content;

    #[Wire('content-encoding'), Required]
    public string $contentEncoding;

    #[Wire('content-size'), Required, Format('int32')]
    public int $contentSize;

    #[Wire('content-type'), Required]
    public string $contentType;

    #[Wire('http-ok'), Required]
    public bool $httpOk;

    #[Wire('http-redirect'), Required]
    public bool $httpRedirect;

    #[Wire('http-status'), Required, Format('int32')]
    public int $httpStatus;

    #[Wire('http-status-message'), Required, Format('int32')]
    public int $httpStatusMessage;

    #[Wire('is-error'), Required]
    public bool $isError;

    #[Wire('is-timeout'), Required]
    public bool $isTimeout;

    #[Wire('language-code'), Required]
    public string $languageCode;

    #[Wire('load-time'), Required]
    public float $loadTime;

    #[Required]
    public StringMap $query;

    #[Required]
    public bool $real;

    #[Wire('server-city'), Required]
    public string $serverCity;

    #[Wire('server-country'), Required]
    public string $serverCountry;

    #[Wire('server-country-code'), Required]
    public string $serverCountryCode;

    #[Wire('server-hostname'), Required]
    public string $serverHostname;

    #[Wire('server-ip'), Required]
    public string $serverIp;

    #[Wire('server-name'), Required]
    public string $serverName;

    #[Wire('server-region'), Required]
    public string $serverRegion;

    #[Required]
    public string $title;

    #[Required]
    public string $url;

    #[Wire('url-path'), Required]
    public string $urlPath;

    #[Wire('url-port'), Required, Format('int32')]
    public int $urlPort;

    #[Wire('url-protocol'), Required]
    public string $urlProtocol;

    #[Required]
    public bool $valid;
}
