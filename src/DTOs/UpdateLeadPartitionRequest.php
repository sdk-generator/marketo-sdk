<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\UpdateLeadPartitionArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateLeadPartitionRequest extends DTO
{
    #[Required]
    public UpdateLeadPartitionArray $input;
}
