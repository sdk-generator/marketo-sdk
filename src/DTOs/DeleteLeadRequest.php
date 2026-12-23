<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\DeleteLeadRequestInput;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeleteLeadRequest extends DTO
{
    #[Required]
    public DeleteLeadRequestInput $input;
}
