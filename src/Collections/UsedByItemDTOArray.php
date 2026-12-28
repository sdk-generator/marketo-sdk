<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\UsedByItemDTO;
use \TypedArray\TypedCollection;

final class UsedByItemDTOArray extends TypedCollection
{
    protected UsedByItemDTO $type;
}
