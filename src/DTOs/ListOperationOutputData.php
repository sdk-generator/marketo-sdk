<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\ListOperationOutputDataReasons;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListOperationOutputData extends DTO
{
    #[Required]
    public int $id;

    public ListOperationOutputDataReasons $reasons;

    public string $status;
}
