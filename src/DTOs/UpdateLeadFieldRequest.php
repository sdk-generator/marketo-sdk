<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\UpdateLeadFieldArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateLeadFieldRequest extends DTO
{
    #[Required]
    public UpdateLeadFieldArray $input;
}
