<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\BulkUsedByItemDTO;
use \TypedArray\TypedCollection;

final class BulkUsedByResponseResult extends TypedCollection
{
    protected BulkUsedByItemDTO $type;
}
