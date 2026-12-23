<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\UpdateLeadField;
use \TypedArray\TypedCollection;

final class UpdateLeadFieldRequestInput extends TypedCollection
{
    protected UpdateLeadField $type;
}
