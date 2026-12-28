<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\V1\Leads\Programs\ByProgramId;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class StatusJson extends UriParams
{
    #[Format('int32')]
    public int $programId;
}
