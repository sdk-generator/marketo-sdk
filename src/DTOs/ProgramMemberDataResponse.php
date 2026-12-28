<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ReasonArray;
use \MarketoSDK\Enums\FormResponseStatus;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ProgramMemberDataResponse extends DTO
{
    #[Required]
    public int $leadId;

    public ReasonArray $reasons;

    #[Required, Format('int32')]
    public int $seq;

    #[Required]
    public FormResponseStatus $status;
}
