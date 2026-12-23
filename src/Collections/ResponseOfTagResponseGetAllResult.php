<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\TagResponseGetAll;
use \TypedArray\TypedCollection;

final class ResponseOfTagResponseGetAllResult extends TypedCollection
{
    protected TagResponseGetAll $type;
}
