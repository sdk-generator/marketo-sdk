<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\Reason;
use \TypedArray\TypedCollection;

final class FormResponseReasons extends TypedCollection
{
    protected Reason $type;
}
