<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\AddCustomObjectTypeFieldArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AddCustomObjectTypeFieldsRequest extends DTO
{
    #[Required]
    public AddCustomObjectTypeFieldArray $input;
}
