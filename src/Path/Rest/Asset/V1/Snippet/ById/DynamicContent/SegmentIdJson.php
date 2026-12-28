<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\Asset\V1\Snippet\ById\DynamicContent;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class SegmentIdJson extends UriParams
{
    #[Format('int32')]
    public int $id;

    #[Format('int32')]
    public int $segmentId;
}
