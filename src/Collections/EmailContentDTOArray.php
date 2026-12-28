<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\EmailContentDTO;
use \TypedArray\TypedCollection;

final class EmailContentDTOArray extends TypedCollection
{
    protected EmailContentDTO $type;
}
