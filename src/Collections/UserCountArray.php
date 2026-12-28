<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\UserCount;
use \TypedArray\TypedCollection;

final class UserCountArray extends TypedCollection
{
    protected UserCount $type;
}
