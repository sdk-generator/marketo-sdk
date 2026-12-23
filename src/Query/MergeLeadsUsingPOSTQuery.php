<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Collections\Integers;
use \SDKRuntime\Request\QueryParams;

final class MergeLeadsUsingPOSTQuery extends QueryParams
{
    public int $leadId;

    public Integers $leadIds;

    public bool $mergeInCRM;
}
