<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\EmailCCFields;
use \TypedArray\TypedCollection;

final class EmailResponseCcFields extends TypedCollection
{
    protected EmailCCFields $type;
}
