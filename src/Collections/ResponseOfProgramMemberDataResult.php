<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ProgramMemberStatusResponse;
use \TypedArray\TypedCollection;

final class ResponseOfProgramMemberDataResult extends TypedCollection
{
    protected ProgramMemberStatusResponse $type;
}
