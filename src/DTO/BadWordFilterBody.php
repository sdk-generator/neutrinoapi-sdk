<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTO;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class BadWordFilterBody extends DTO
{
    public string $catalog;

    #[Wire('censor-character')]
    public string $censorCharacter;

    #[Required]
    public string $content;
}
