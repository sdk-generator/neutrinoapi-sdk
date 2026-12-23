<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTO;

use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Models\DTO;

final class PhonePlaybackBody extends DTO
{
    #[Wire('audio-url'), Required]
    public string $audioUrl;

    #[Format('int32')]
    public int $limit;

    #[Wire('limit-ttl'), Format('int32')]
    public int $limitTtl;

    #[Required]
    public string $number;
}
