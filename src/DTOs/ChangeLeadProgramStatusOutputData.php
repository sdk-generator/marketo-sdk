<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ChangeLeadProgramStatusOutputDataReasons;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ChangeLeadProgramStatusOutputData extends DTO
{
    #[Required]
    public int $id;

    public ChangeLeadProgramStatusOutputDataReasons $reasons;

    #[Required]
    public string $status;
}
