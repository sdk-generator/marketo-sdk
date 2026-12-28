<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ReasonArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ChangeLeadProgramStatusOutputData extends DTO
{
    #[Required]
    public int $id;

    public ReasonArray $reasons;

    #[Required]
    public string $status;
}
