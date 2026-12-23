<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \NeutrinoAPISDK\Collections\HostReputationResponseLists;
use \SDKRuntime\Attributes\{Format, Required, Wire};
use \SDKRuntime\Models\DTO;

final class HostReputationResponse extends DTO
{
    #[Required]
    public string $host;

    #[Wire('is-listed'), Required]
    public bool $isListed;

    #[Wire('list-count'), Required, Format('int32')]
    public int $listCount;

    #[Required]
    public HostReputationResponseLists $lists;
}
