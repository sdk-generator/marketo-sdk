<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\NamedAccountArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeleteNamedAccountRequest extends DTO
{
    public string $deleteBy;

    #[Required]
    public NamedAccountArray $input;
}
