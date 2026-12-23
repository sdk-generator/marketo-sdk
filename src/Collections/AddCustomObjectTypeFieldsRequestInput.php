<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\AddCustomObjectTypeField;
use \TypedArray\TypedCollection;

final class AddCustomObjectTypeFieldsRequestInput extends TypedCollection
{
    protected AddCustomObjectTypeField $type;
}
