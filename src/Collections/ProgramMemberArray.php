<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ProgramMember;
use \TypedArray\TypedCollection;

final class ProgramMemberArray extends TypedCollection
{
    protected ProgramMember $type;
}
