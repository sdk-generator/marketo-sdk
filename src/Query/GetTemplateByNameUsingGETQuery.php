<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\EmailTemplate\ByNameJson\Get\QueryStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetTemplateByNameUsingGETQuery extends QueryParams
{
    #[Required]
    public string $name;

    public QueryStatus $status;
}
