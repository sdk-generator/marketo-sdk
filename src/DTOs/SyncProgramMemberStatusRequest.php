<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ProgramMemberStatusArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SyncProgramMemberStatusRequest extends DTO
{
    #[Required]
    public ProgramMemberStatusArray $input;

    #[Required]
    public string $statusName;
}
