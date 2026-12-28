<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Collections;

use \NeutrinoAPISDK\DTOs\Location;
use \TypedArray\TypedCollection;

final class LocationArray extends TypedCollection
{
    protected Location $type;
}
