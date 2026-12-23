<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ProgramResponse;
use \TypedArray\TypedCollection;

final class ResponseOfProgramResponseResult extends TypedCollection
{
    protected ProgramResponse $type;
}
