<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\EmailContentResponse;
use \TypedArray\TypedCollection;

final class ResponseOfEmailContentResponseResult extends TypedCollection
{
    protected EmailContentResponse $type;
}
