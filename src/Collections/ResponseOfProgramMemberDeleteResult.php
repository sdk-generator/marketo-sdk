<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ProgramMemberDeleteResponse;
use \TypedArray\TypedCollection;

final class ResponseOfProgramMemberDeleteResult extends TypedCollection
{
    protected ProgramMemberDeleteResponse $type;
}
