<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\Namedaccounts\Schema\FieldsJson;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $batchSize;

    public string $nextPageToken;
}
