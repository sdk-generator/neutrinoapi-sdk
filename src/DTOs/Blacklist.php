<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Blacklist extends DTO
{
    #[Wire('is-listed'), Required]
    public bool $isListed;

    #[Wire('list-host'), Required]
    public string $listHost;

    #[Wire('list-name'), Required]
    public string $listName;

    #[Wire('list-rating'), Required, Format('int32')]
    public int $listRating;

    #[Wire('response-time'), Required, Format('int32')]
    public int $responseTime;

    #[Wire('return-code'), Required]
    public string $returnCode;

    #[Wire('txt-record'), Required]
    public string $txtRecord;
}
