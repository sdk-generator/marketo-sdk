<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\UsedByItemDTO;
use \TypedArray\TypedCollection;

final class UsedByResponseResult extends TypedCollection
{
    protected UsedByItemDTO $type;
}
