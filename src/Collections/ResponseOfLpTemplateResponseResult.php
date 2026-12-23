<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\LpTemplateResponse;
use \TypedArray\TypedCollection;

final class ResponseOfLpTemplateResponseResult extends TypedCollection
{
    protected LpTemplateResponse $type;
}
