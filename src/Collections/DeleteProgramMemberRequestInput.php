<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\ProgramMemberDelete;
use \TypedArray\TypedCollection;

final class DeleteProgramMemberRequestInput extends TypedCollection
{
    protected ProgramMemberDelete $type;
}
