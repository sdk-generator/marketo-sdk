<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetChannelByNameUsingGETQuery extends QueryParams
{
    #[Required]
    public string $Name;
}
