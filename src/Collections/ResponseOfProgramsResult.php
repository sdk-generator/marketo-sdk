<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\Program;
use \TypedArray\TypedCollection;

final class ResponseOfProgramsResult extends TypedCollection
{
    protected Program $type;
}
