<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\Folder\ByNameJson;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $name;

    public string $root;

    public string $type;

    public string $workSpace;
}
