<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\DeleteCustomObjectTypeField;
use \TypedArray\TypedCollection;

final class DeleteCustomObjectTypeFieldsRequestInput extends TypedCollection
{
    protected DeleteCustomObjectTypeField $type;
}
