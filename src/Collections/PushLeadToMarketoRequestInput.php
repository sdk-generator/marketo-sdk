<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\PushLead;
use \TypedArray\TypedCollection;

final class PushLeadToMarketoRequestInput extends TypedCollection
{
    protected PushLead $type;
}
