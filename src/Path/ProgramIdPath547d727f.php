<?php
declare(strict_types=1);

namespace MarketoSDK\Path;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\UriParams;

final class ProgramIdPath547d727f extends UriParams
{
    #[Required, Format('int32')]
    public int $programId;
}
