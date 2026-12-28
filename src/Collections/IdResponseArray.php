<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\IdResponse;
use \TypedArray\TypedCollection;

final class IdResponseArray extends TypedCollection
{
    protected IdResponse $type;
}
