<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\TagResponse;
use \TypedArray\TypedCollection;

final class TagResponseArray extends TypedCollection
{
    protected TagResponse $type;
}
