<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Timezone extends DTO
{
    #[Required]
    public string $abbr;

    #[Required]
    public string $date;

    #[Required]
    public string $id;

    #[Required]
    public string $name;

    #[Required]
    public string $offset;

    #[Required]
    public string $time;
}
