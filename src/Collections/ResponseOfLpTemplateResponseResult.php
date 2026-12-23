<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\LpTemplateResponse;
use \TypedArray\TypedCollection;

final class ResponseOfLpTemplateResponseResult extends TypedCollection
{
    protected LpTemplateResponse $type;
}
