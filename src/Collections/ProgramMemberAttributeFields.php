<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\LeadAttribute2Fields;
use \TypedArray\TypedCollection;

final class ProgramMemberAttributeFields extends TypedCollection
{
    protected LeadAttribute2Fields $type;
}
