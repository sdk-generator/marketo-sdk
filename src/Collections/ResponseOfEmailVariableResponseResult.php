<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\EmailVariableResponse;
use \TypedArray\TypedCollection;

final class ResponseOfEmailVariableResponseResult extends TypedCollection
{
    protected EmailVariableResponse $type;
}
