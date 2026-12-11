<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Collections;

/** @extends \TypedArray\TypedArray<\NeutrinoAPISDK\DTOs\Location> */
final class LocationArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \NeutrinoAPISDK\DTOs\Location::class;
}
