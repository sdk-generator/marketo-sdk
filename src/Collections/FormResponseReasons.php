<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\Reason;
use \TypedArray\TypedCollection;

final class FormResponseReasons extends TypedCollection
{
    protected Reason $type;
}
