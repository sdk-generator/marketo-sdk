<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\StaticListResponse;
use \TypedArray\TypedCollection;

final class ResponseOfStaticListResponseResult extends TypedCollection
{
    protected StaticListResponse $type;
}
