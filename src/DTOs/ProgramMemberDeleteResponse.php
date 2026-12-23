<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ProgramMemberDeleteResponseReasons;
use \MarketoSDK\Enums\ProgramMemberDeleteResponseStatus;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ProgramMemberDeleteResponse extends DTO
{
    #[Required]
    public int $leadId;

    public ProgramMemberDeleteResponseReasons $reasons;

    #[Required, Format('int32')]
    public int $seq;

    #[Required]
    public ProgramMemberDeleteResponseStatus $status;
}
