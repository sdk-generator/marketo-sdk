<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\CustomActivity;
use \TypedArray\TypedCollection;

final class ResponseOfCustomActivityResult extends TypedCollection
{
    protected CustomActivity $type;
}
