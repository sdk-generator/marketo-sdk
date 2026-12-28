<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ReasonArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListOperationOutputData extends DTO
{
    #[Required]
    public int $id;

    public ReasonArray $reasons;

    public string $status;
}
