<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Bulk\V1\Program\ByProgramId\Members\ImportJson;

use \MarketoSDK\Enums\Bulk\V1\Program\ByProgramId\Members\ImportJson\Post\QueryFormat;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    #[Required]
    public QueryFormat $format;

    #[Required]
    public string $programMemberStatus;
}
