<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Status4;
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

    public Status4 $status;
}
