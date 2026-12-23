<?php
declare(strict_types=1);

namespace MarketoSDK\DTO;

use \MarketoSDK\Enums\FolderType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeleteFolderUsingPOSTBody extends DTO
{
    #[Required]
    public FolderType $type;
}
