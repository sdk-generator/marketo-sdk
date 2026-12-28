<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\FoldersJson;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $maxDepth;

    #[Format('int32')]
    public int $maxReturn;

    #[Format('int32')]
    public int $offset;

    public string $root;

    public string $workSpace;
}
