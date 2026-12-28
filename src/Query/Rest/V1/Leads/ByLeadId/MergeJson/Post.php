<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\Leads\ByLeadId\MergeJson;

use \MarketoSDK\Collections\Integers;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public int $leadId;

    public Integers $leadIds;

    public bool $mergeInCRM;
}
