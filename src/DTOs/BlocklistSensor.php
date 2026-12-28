<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class BlocklistSensor extends DTO
{
    #[Required]
    public string $blocklist;

    #[Required]
    public string $description;

    #[Required, Format('int32')]
    public int $id;
}
