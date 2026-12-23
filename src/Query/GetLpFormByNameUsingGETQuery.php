<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\Form\ByNameJson\Get\QueryStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetLpFormByNameUsingGETQuery extends QueryParams
{
    public string $folder;

    #[Required]
    public string $name;

    public QueryStatus $status;
}
