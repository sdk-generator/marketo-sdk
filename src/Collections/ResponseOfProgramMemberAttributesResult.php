<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ProgramMemberAttribute;
use \TypedArray\TypedCollection;

final class ResponseOfProgramMemberAttributesResult extends TypedCollection
{
    protected ProgramMemberAttribute $type;
}
