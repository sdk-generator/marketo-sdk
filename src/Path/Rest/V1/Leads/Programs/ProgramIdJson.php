<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\V1\Leads\Programs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class ProgramIdJson extends UriParams
{
    #[Format('int32')]
    public int $programId;
}
