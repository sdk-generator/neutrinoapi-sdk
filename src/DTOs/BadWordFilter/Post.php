<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs\BadWordFilter;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public string $catalog;

    #[Wire('censor-character')]
    public string $censorCharacter;

    #[Required]
    public string $content;
}
