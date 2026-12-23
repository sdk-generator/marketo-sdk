<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ObjectMetaData;
use \TypedArray\TypedCollection;

final class ResponseOfObjectMetaDataResult extends TypedCollection
{
    protected ObjectMetaData $type;
}
