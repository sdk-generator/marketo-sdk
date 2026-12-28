<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ProgramMemberDeleteArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeleteProgramMemberRequest extends DTO
{
    #[Required]
    public ProgramMemberDeleteArray $input;
}
