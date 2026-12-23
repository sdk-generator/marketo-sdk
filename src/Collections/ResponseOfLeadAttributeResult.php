<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\LeadAttribute;
use \TypedArray\TypedCollection;

final class ResponseOfLeadAttributeResult extends TypedCollection
{
    protected LeadAttribute $type;
}
