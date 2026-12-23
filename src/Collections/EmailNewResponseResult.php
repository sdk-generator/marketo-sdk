<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\EmailDetailDTO;
use \TypedArray\TypedCollection;

final class EmailNewResponseResult extends TypedCollection
{
    protected EmailDetailDTO $type;
}
