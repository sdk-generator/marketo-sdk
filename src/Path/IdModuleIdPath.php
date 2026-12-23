<?php
declare(strict_types=1);

namespace MarketoSDK\Path;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\UriParams;

final class IdModuleIdPath extends UriParams
{
    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $moduleId;
}
