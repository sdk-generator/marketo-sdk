<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\AddCustomObjectTypeFieldsRequestInput;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AddCustomObjectTypeFieldsRequest extends DTO
{
    #[Required]
    public AddCustomObjectTypeFieldsRequestInput $input;
}
