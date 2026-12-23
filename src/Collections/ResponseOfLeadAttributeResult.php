<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\LeadAttribute;
use \TypedArray\TypedCollection;

final class ResponseOfLeadAttributeResult extends TypedCollection
{
    protected LeadAttribute $type;
}
