<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\EmailModuleResponse;
use \TypedArray\TypedCollection;

final class ResponseOfEmailModuleResponseResult extends TypedCollection
{
    protected EmailModuleResponse $type;
}
