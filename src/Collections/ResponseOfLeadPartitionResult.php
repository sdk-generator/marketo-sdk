<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\LeadPartition;
use \TypedArray\TypedCollection;

final class ResponseOfLeadPartitionResult extends TypedCollection
{
    protected LeadPartition $type;
}
