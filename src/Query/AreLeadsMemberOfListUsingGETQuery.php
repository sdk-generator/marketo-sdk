<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Collections\Integers;
use \SDKRuntime\Request\QueryParams;

final class AreLeadsMemberOfListUsingGETQuery extends QueryParams
{
    public Integers $id;
}
