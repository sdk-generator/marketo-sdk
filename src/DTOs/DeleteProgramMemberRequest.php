<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\DeleteProgramMemberRequestInput;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeleteProgramMemberRequest extends DTO
{
    #[Required]
    public DeleteProgramMemberRequestInput $input;
}
