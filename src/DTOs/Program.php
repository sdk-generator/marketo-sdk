<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Program extends DTO
{
    #[Required]
    public bool $acquiredBy;

    #[Required]
    public int $id;

    #[Required]
    public bool $isExhausted;

    #[Required]
    public string $membershipDate;

    public string $nurtureCadence;

    #[Required]
    public string $progressionStatus;

    #[Required]
    public bool $reachedSuccess;

    public string $stream;

    #[Required]
    public string $updatedAt;
}
