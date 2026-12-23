<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\CreateLeadFieldRequestInput;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateLeadFieldRequest extends DTO
{
    #[Required]
    public CreateLeadFieldRequestInput $input;
}
