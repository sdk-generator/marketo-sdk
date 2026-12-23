<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ProgramMemberStatusResponseReasons;
use \MarketoSDK\Enums\Status8;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ProgramMemberStatusResponse extends DTO
{
    #[Required]
    public int $leadId;

    public ProgramMemberStatusResponseReasons $reasons;

    #[Required, Format('int32')]
    public int $seq;

    #[Required]
    public Status8 $status;
}
