<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\AssociatedStateDTO;
use \TypedArray\TypedCollection;

final class EmailTemplateContentDTOAssociatedStates extends TypedCollection
{
    protected AssociatedStateDTO $type;
}
