<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\ActivityType;
use \TypedArray\TypedCollection;

final class ResponseOfActivityTypeResult extends TypedCollection
{
    protected ActivityType $type;
}
