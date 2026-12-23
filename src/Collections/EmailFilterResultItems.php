<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\EmailContentDTO;
use \TypedArray\TypedCollection;

final class EmailFilterResultItems extends TypedCollection
{
    protected EmailContentDTO $type;
}
