<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Collections\Integers;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class RemoveLeadsFromListUsingDELETEQuery extends QueryParams
{
    #[Required]
    public Integers $id;
}
