<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\TagRequest;
use \TypedArray\TypedCollection;

final class TagRequestArray extends TypedCollection
{
    protected TagRequest $type;
}
