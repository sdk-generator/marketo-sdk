<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SyncProgramMemberStatusRequestInput;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SyncProgramMemberStatusRequest extends DTO
{
    #[Required]
    public SyncProgramMemberStatusRequestInput $input;

    #[Required]
    public string $statusName;
}
