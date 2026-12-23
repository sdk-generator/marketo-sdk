<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\EmailResponse;
use \TypedArray\TypedCollection;

final class ResponseOfEmailResponseResult extends TypedCollection
{
    protected EmailResponse $type;
}
