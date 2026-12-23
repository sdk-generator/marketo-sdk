<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\EmailCCFields;
use \TypedArray\TypedCollection;

final class ResponseOfEmailCCFieldsResponseResult extends TypedCollection
{
    protected EmailCCFields $type;
}
