<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\AddNamedAccountListMemberRequestInput;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AddNamedAccountListMemberRequest extends DTO
{
    #[Required]
    public AddNamedAccountListMemberRequestInput $input;
}
