<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ListModel;
use \TypedArray\TypedCollection;

final class ResponseOfListsResult extends TypedCollection
{
    protected ListModel $type;
}
