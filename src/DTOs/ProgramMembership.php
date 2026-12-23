<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProgramMembership extends DTO
{
    public bool $acquiredBy;

    public bool $isExhausted;

    #[Required]
    public string $membershipDate;

    public string $nurtureCadence;

    #[Required]
    public string $progressionStatus;

    public bool $reachedSuccess;

    public string $stream;
}
