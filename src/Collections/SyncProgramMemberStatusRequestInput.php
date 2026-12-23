<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\ProgramMemberStatus;
use \TypedArray\TypedCollection;

final class SyncProgramMemberStatusRequestInput extends TypedCollection
{
    protected ProgramMemberStatus $type;
}
