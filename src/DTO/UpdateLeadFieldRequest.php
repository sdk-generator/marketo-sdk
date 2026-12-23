<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\UpdateLeadFieldRequestInput;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateLeadFieldRequest extends DTO
{
    #[Required]
    public UpdateLeadFieldRequestInput $input;
}
