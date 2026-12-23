<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\ObjectDependentAsset;
use \TypedArray\TypedCollection;

final class ResponseOfObjectDependentAssetsResult extends TypedCollection
{
    protected ObjectDependentAsset $type;
}
