<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\AddRolesRequestInput;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AddRolesRequest extends DTO
{
    #[Required]
    public AddRolesRequestInput $input;
}
