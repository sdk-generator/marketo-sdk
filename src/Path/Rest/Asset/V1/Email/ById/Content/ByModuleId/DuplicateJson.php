<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\Asset\V1\Email\ById\Content\ByModuleId;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class DuplicateJson extends UriParams
{
    #[Format('int32')]
    public int $id;

    public string $moduleId;
}
