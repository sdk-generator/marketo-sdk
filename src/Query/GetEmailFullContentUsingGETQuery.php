<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\{Status4, Type16};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetEmailFullContentUsingGETQuery extends QueryParams
{
    #[Format('int32')]
    public int $leadId;

    public Status4 $status;

    public Type16 $type;
}
