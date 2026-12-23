<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\DeleteSalesPersonRequestInput;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeleteSalesPersonRequest extends DTO
{
    public string $deleteBy;

    #[Required]
    public DeleteSalesPersonRequestInput $input;
}
