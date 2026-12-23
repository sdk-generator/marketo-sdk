<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\DeleteCustomObjectTypeFieldsRequestInput;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeleteCustomObjectTypeFieldsRequest extends DTO
{
    #[Required]
    public DeleteCustomObjectTypeFieldsRequestInput $input;
}
