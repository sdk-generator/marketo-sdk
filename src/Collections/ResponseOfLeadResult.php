<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\Lead;
use \TypedArray\TypedCollection;

final class ResponseOfLeadResult extends TypedCollection
{
    protected Lead $type;
}
