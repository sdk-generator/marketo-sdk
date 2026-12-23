<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\AddCustomObjectTypeFieldsRequestInput;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AddCustomObjectTypeFieldsRequest extends DTO
{
    #[Required]
    public AddCustomObjectTypeFieldsRequestInput $input;
}
