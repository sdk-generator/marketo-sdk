<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ImportProgramMemberResponse;
use \TypedArray\TypedCollection;

final class ResponseOfImportProgramMemberResponseResult extends TypedCollection
{
    protected ImportProgramMemberResponse $type;
}
