<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\FolderType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetFolderByIdUsingGETQuery extends QueryParams
{
    #[Required]
    public FolderType $type;
}
