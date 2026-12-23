<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Collections;

use \NeutrinoAPISDK\DTOs\Timezone;
use \TypedArray\TypedMap;

final class GeocodeReverseResponseTimezone extends TypedMap
{
    protected Timezone $type;
}
