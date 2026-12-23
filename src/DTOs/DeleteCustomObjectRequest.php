<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\DeleteCustomObjectRequestInput;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeleteCustomObjectRequest extends DTO
{
    public string $deleteBy;

    #[Required]
    public DeleteCustomObjectRequestInput $input;
}
