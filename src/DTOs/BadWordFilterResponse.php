<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \NeutrinoAPISDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Models\DTO;

final class BadWordFilterResponse extends DTO
{
    #[Wire('bad-words-list'), Required]
    public Strings $badWordsList;

    #[Wire('bad-words-total'), Required, Format('int32')]
    public int $badWordsTotal;

    #[Wire('censored-content'), Required]
    public string $censoredContent;

    #[Wire('is-bad'), Required]
    public bool $isBad;
}
