<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\V1\Lists\ByListId\Leads;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class IsmemberJson extends UriParams
{
    #[Format('int32')]
    public int $listId;
}
