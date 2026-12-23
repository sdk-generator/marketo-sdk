<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Enums\Type5;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeleteFolderUsingPOSTBody extends DTO
{
    #[Required]
    public Type5 $type;
}
