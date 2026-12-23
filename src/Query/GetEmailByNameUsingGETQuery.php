<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\Email\ByNameJson\Get\QueryStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetEmailByNameUsingGETQuery extends QueryParams
{
    public string $folder;

    #[Required]
    public string $name;

    public QueryStatus $status;
}
