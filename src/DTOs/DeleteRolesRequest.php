<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\DeleteRolesRequestInput;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeleteRolesRequest extends DTO
{
    #[Required]
    public DeleteRolesRequestInput $input;
}
