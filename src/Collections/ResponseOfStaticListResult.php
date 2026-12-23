<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\StaticList;
use \TypedArray\TypedCollection;

final class ResponseOfStaticListResult extends TypedCollection
{
    protected StaticList $type;
}
