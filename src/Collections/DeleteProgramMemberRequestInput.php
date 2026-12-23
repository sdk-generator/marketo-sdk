<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ProgramMemberDelete;
use \TypedArray\TypedCollection;

final class DeleteProgramMemberRequestInput extends TypedCollection
{
    protected ProgramMemberDelete $type;
}
