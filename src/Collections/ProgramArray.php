<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\Program;
use \TypedArray\TypedCollection;

final class ProgramArray extends TypedCollection
{
    protected Program $type;
}
