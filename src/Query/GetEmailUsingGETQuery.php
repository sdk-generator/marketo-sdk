<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\EmailsJson\Get\QueryStatus;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetEmailUsingGETQuery extends QueryParams
{
    public string $earliestUpdatedAt;

    public string $folder;

    public string $latestUpdatedAt;

    #[Format('int32')]
    public int $maxReturn;

    #[Format('int32')]
    public int $offset;

    public QueryStatus $status;
}
