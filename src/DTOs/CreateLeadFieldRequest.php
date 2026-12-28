<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\CreateLeadFieldArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateLeadFieldRequest extends DTO
{
    #[Required]
    public CreateLeadFieldArray $input;
}
