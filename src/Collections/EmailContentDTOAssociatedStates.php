<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\AssociatedStateDTO;
use \TypedArray\TypedCollection;

final class EmailContentDTOAssociatedStates extends TypedCollection
{
    protected AssociatedStateDTO $type;
}
