<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\V1\ListModel\ByListId;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class LeadsJson extends UriParams
{
    #[Format('int32')]
    public int $listId;
}
