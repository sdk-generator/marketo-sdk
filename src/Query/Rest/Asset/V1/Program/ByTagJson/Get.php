<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\Program\ByTagJson;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $maxReturn;

    #[Format('int32')]
    public int $offset;

    #[Required]
    public string $tagType;

    #[Required]
    public string $tagValue;
}
