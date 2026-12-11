<?php

declare(strict_types=1);

namespace NeutrinoAPISDK\Collections;

/** @extends \TypedArray\TypedArray<\NeutrinoAPISDK\DTOs\Blacklist> */
final class BlacklistArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \NeutrinoAPISDK\DTOs\Blacklist::class;
}
