<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\IdResponse;
use \TypedArray\TypedCollection;

final class ResponseOfIdResponseResult extends TypedCollection
{
    protected IdResponse $type;
}
