<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ChangeLeadProgramStatusRequestInput;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ChangeLeadProgramStatusRequest extends DTO
{
    #[Required]
    public ChangeLeadProgramStatusRequestInput $input;

    #[Required]
    public string $status;
}
