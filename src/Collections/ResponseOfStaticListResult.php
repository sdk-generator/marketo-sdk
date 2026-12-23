<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\StaticList;
use \TypedArray\TypedCollection;

final class ResponseOfStaticListResult extends TypedCollection
{
    protected StaticList $type;
}
