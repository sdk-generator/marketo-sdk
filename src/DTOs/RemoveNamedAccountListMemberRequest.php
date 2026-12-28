<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\NamedAccountArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RemoveNamedAccountListMemberRequest extends DTO
{
    #[Required]
    public NamedAccountArray $input;
}
