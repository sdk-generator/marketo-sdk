<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\EmailModuleResponse;
use \TypedArray\TypedCollection;

final class ResponseOfEmailModuleResponseResult extends TypedCollection
{
    protected EmailModuleResponse $type;
}
