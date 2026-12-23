<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ProgramMemberDataResponseReasons;
use \MarketoSDK\Enums\ProgramMemberDataResponseStatus;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ProgramMemberDataResponse extends DTO
{
    #[Required]
    public int $leadId;

    public ProgramMemberDataResponseReasons $reasons;

    #[Required, Format('int32')]
    public int $seq;

    #[Required]
    public ProgramMemberDataResponseStatus $status;
}
