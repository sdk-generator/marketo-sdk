<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\Folder\IdJson;

use \MarketoSDK\Enums\FolderType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public FolderType $type;
}
