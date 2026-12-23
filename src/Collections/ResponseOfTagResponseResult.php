<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\TagResponse;
use \TypedArray\TypedCollection;

final class ResponseOfTagResponseResult extends TypedCollection
{
    protected TagResponse $type;
}
