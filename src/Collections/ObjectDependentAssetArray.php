<?php

declare(strict_types=1);

namespace MarketoSDK\Collections;

/** @extends \TypedArray\TypedArray<\MarketoSDK\DTOs\ObjectDependentAsset> */
final class ObjectDependentAssetArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MarketoSDK\DTOs\ObjectDependentAsset::class;
}
