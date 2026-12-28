<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\Asset\V1\Email\ById\Variable;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class NameJson extends UriParams
{
    #[Format('int32')]
    public int $id;

    public string $name;
}
