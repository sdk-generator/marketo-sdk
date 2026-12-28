<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ProgramResponse;
use \TypedArray\TypedCollection;

final class ProgramResponseArray extends TypedCollection
{
    protected ProgramResponse $type;
}
