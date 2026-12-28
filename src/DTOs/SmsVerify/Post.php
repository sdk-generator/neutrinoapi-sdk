<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs\SmsVerify;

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

    #[Wire('security-code'), Format('int32')]
    public int $securityCode;
}
