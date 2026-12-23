<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Collections\RemoveNamedAccountListMemberRequestInput;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RemoveNamedAccountListMemberRequest extends DTO
{
    #[Required]
    public RemoveNamedAccountListMemberRequestInput $input;
}
