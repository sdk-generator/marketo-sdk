<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class LeadPartition extends DTO
{
    public string $description;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;
}
