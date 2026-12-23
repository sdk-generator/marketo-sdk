<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SegmentationResponse;
use \TypedArray\TypedCollection;

final class ResponseOfSegmentationResponseResult extends TypedCollection
{
    protected SegmentationResponse $type;
}
