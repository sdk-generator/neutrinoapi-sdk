<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Collections;

use \NeutrinoAPISDK\DTO\Timezone;
use \TypedArray\TypedMap;

final class GeocodeReverseResponseTimezone extends TypedMap
{
    protected Timezone $type;
}
