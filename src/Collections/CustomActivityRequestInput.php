<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\CustomActivity;
use \TypedArray\TypedCollection;

final class CustomActivityRequestInput extends TypedCollection
{
    protected CustomActivity $type;
}
