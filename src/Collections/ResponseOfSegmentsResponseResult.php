<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SegmentsResponse;
use \TypedArray\TypedCollection;

final class ResponseOfSegmentsResponseResult extends TypedCollection
{
    protected SegmentsResponse $type;
}
