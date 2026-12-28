<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class UpdateLeadPartition extends DTO
{
    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $partitionName;
}
