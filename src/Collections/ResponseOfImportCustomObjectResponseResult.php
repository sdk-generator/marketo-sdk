<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\ImportCustomObjectResponse;
use \TypedArray\TypedCollection;

final class ResponseOfImportCustomObjectResponseResult extends TypedCollection
{
    protected ImportCustomObjectResponse $type;
}
