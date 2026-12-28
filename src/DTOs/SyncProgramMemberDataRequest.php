<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ProgramMemberDataArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SyncProgramMemberDataRequest extends DTO
{
    #[Required]
    public ProgramMemberDataArray $input;
}
