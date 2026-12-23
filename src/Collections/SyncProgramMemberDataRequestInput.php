<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\ProgramMemberData;
use \TypedArray\TypedCollection;

final class SyncProgramMemberDataRequestInput extends TypedCollection
{
    protected ProgramMemberData $type;
}
