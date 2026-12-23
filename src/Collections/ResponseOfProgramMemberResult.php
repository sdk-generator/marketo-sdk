<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ProgramMember;
use \TypedArray\TypedCollection;

final class ResponseOfProgramMemberResult extends TypedCollection
{
    protected ProgramMember $type;
}
