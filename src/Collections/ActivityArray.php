<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\Activity;
use \TypedArray\TypedCollection;

final class ActivityArray extends TypedCollection
{
    protected Activity $type;
}
