<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Collections\IPInfoResponse;

use \NeutrinoAPISDK\DTOs\Timezone as DTOsTimezone;
use \TypedArray\TypedMap;

final class Timezone extends TypedMap
{
    protected DTOsTimezone $type;
}
