<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\LeadInputData;
use \TypedArray\TypedCollection;

final class DeleteLeadRequestInput extends TypedCollection
{
    protected LeadInputData $type;
}
