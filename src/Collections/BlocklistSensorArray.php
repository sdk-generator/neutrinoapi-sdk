<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Collections;

/** @extends \TypedArray\TypedArray<\NeutrinoAPISDK\DTOs\BlocklistSensor> */
final class BlocklistSensorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \NeutrinoAPISDK\DTOs\BlocklistSensor::class;
}
