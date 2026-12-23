<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetUsersUsingGETQuery extends QueryParams
{
    public bool $includeRoleWorkspace;

    #[Format('int32')]
    public int $pageOffset;

    #[Format('int32')]
    public int $pageSize;
}
