<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\UpdateLeadPartitionRequestInput;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateLeadPartitionRequest extends DTO
{
    #[Required]
    public UpdateLeadPartitionRequestInput $input;
}
