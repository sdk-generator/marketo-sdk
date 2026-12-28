<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Userservice\Management\V1\Users\AllusersJson;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $includeRoleWorkspace;

    #[Format('int32')]
    public int $pageOffset;

    #[Format('int32')]
    public int $pageSize;
}
