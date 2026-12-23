<?php
declare(strict_types=1);

namespace MarketoSDK\Path;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\UriParams;

final class IdPathe8c382b7 extends UriParams
{
    #[Required, Format('int32')]
    public int $id;
}
