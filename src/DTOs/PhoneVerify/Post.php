<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs\PhoneVerify;

use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Wire('code-length'), Format('int32')]
    public int $codeLength;

    #[Wire('country-code')]
    public string $countryCode;

    #[Wire('language-code')]
    public string $languageCode;

    #[Format('int32')]
    public int $limit;

    #[Wire('limit-ttl'), Format('int32')]
    public int $limitTtl;

    #[Required]
    public string $number;

    #[Wire('playback-delay'), Format('int32')]
    public int $playbackDelay;

    #[Wire('security-code'), Format('int32')]
    public int $securityCode;
}
