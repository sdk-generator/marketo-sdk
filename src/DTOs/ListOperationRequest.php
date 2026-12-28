<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\LeadInputDataArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListOperationRequest extends DTO
{
    #[Required]
    public LeadInputDataArray $input;
}
