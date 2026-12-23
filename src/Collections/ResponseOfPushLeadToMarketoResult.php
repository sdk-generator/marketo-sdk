<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\Lead;
use \TypedArray\TypedCollection;

final class ResponseOfPushLeadToMarketoResult extends TypedCollection
{
    protected Lead $type;
}
