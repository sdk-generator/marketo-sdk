<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\Activity;
use \TypedArray\TypedCollection;

final class ResponseOfActivityResult extends TypedCollection
{
    protected Activity $type;
}
