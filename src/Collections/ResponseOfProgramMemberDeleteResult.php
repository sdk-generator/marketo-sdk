<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\ProgramMemberDeleteResponse;
use \TypedArray\TypedCollection;

final class ResponseOfProgramMemberDeleteResult extends TypedCollection
{
    protected ProgramMemberDeleteResponse $type;
}
