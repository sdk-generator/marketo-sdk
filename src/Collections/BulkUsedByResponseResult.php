<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\BulkUsedByItemDTO;
use \TypedArray\TypedCollection;

final class BulkUsedByResponseResult extends TypedCollection
{
    protected BulkUsedByItemDTO $type;
}
