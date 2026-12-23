<?php
declare(strict_types=1);

namespace NeutrinoAPISDK\Collections;

use \NeutrinoAPISDK\DTOs\Blacklist;
use \TypedArray\TypedCollection;

final class HostReputationResponseLists extends TypedCollection
{
    protected Blacklist $type;
}
