<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\CreateLeadField;
use \TypedArray\TypedCollection;

final class CreateLeadFieldRequestInput extends TypedCollection
{
    protected CreateLeadField $type;
}
