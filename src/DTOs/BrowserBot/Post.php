<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs\BrowserBot;

use \NeutrinoAPISDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Format('int32')]
    public int $delay;

    public Strings $exec;

    #[Wire('ignore-certificate-errors')]
    public bool $ignoreCertificateErrors;

    public string $selector;

    #[Format('int32')]
    public int $timeout;

    #[Required]
    public string $url;

    #[Wire('user-agent')]
    public string $userAgent;
}
