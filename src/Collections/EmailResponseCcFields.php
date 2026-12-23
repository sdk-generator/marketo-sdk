<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\EmailCCFields;
use \TypedArray\TypedCollection;

final class EmailResponseCcFields extends TypedCollection
{
    protected EmailCCFields $type;
}
