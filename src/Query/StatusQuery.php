<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Status4;
use \SDKRuntime\Request\QueryParams;

final class StatusQuery extends QueryParams
{
    public Status4 $status;
}
