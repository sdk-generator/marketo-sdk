<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\FormsJson\Get\QueryStatus;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class BrowseForms2UsingGETQuery extends QueryParams
{
    public string $folder;

    #[Format('int32')]
    public int $maxReturn;

    public string $offset;

    public QueryStatus $status;
}
