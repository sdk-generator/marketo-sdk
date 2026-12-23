<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\PickListDTO;
use \TypedArray\TypedCollection;

final class FormVisibilityRuleDTOPicklistFilterValues extends TypedCollection
{
    protected PickListDTO $type;
}
