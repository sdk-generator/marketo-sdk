<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ResponseOfAllUsers;
use \TypedArray\TypedCollection;

final class ResponseOfAllUsersArray extends TypedCollection
{
    protected ResponseOfAllUsers $type;
}
