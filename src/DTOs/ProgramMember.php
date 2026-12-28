<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ProgramMember extends DTO
{
    #[Required]
    public bool $acquiredBy;

    #[Required, Format('int32')]
    public int $leadId;

    #[Required]
    public string $membershipDate;

    #[Required, Format('int32')]
    public int $programId;

    #[Required]
    public bool $reachedSuccess;

    #[Required, Format('int32')]
    public int $seq;
}
