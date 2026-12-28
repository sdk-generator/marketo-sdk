<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\NamedAccountListArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeleteNamedAccountListRequest extends DTO
{
    public string $deleteBy;

    #[Required]
    public NamedAccountListArray $input;
}
