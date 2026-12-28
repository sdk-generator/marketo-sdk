<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\Lists\ByListId\Leads\IsmemberJson;

use \MarketoSDK\Collections\Integers;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public Integers $id;
}
