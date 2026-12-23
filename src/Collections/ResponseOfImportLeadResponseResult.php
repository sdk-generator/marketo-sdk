<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ImportLeadResponse;
use \TypedArray\TypedCollection;

final class ResponseOfImportLeadResponseResult extends TypedCollection
{
    protected ImportLeadResponse $type;
}
