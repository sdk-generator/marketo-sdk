<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\EmailContentResponse;
use \TypedArray\TypedCollection;

final class EmailContentResponseArray extends TypedCollection
{
    protected EmailContentResponse $type;
}
