<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\CustomObject;
use \TypedArray\TypedCollection;

final class DeleteCustomObjectRequestInput extends TypedCollection
{
    protected CustomObject $type;
}
