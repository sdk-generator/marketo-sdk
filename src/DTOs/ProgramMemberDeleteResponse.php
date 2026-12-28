<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ReasonArray;
use \MarketoSDK\Enums\ProgramMemberDeleteResponseStatus;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ProgramMemberDeleteResponse extends DTO
{
    #[Required]
    public int $leadId;

    public ReasonArray $reasons;

    #[Required, Format('int32')]
    public int $seq;

    #[Required]
    public ProgramMemberDeleteResponseStatus $status;
}
