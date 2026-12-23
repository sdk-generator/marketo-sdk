<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\ProgramMemberAttribute;
use \TypedArray\TypedCollection;

final class ResponseOfProgramMemberAttributesResult extends TypedCollection
{
    protected ProgramMemberAttribute $type;
}
