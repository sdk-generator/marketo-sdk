<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\ResponseOfAllUsers;
use \TypedArray\TypedCollection;

final class GetUsersUsingGETResponse200 extends TypedCollection
{
    protected ResponseOfAllUsers $type;
}
