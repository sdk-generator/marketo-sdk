<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\Activities\PagingtokenJson;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $sinceDatetime;
}
