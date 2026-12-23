<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\DeleteCustomObjectTypeField;
use \TypedArray\TypedCollection;

final class DeleteCustomObjectTypeFieldsRequestInput extends TypedCollection
{
    protected DeleteCustomObjectTypeField $type;
}
