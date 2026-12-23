<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetFolderByNameUsingGETQuery extends QueryParams
{
    #[Required]
    public string $name;

    public string $root;

    public string $type;

    public string $workSpace;
}
