<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\Asset\V1\StaticList\IdJson;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class Post extends UriParams
{
    #[Format('int32')]
    public int $id;
}
