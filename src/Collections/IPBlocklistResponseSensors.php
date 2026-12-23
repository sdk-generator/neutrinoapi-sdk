<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Collections;

use \NeutrinoAPISDK\DTOs\BlocklistSensor;
use \TypedArray\TypedCollection;

final class IPBlocklistResponseSensors extends TypedCollection
{
    protected BlocklistSensor $type;
}
