<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ObjectDependentAsset;
use \TypedArray\TypedCollection;

final class ResponseOfObjectDependentAssetsResult extends TypedCollection
{
    protected ObjectDependentAsset $type;
}
