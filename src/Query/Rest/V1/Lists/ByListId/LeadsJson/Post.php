<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\Lists\ByListId\LeadsJson;

use \MarketoSDK\Collections\Integers;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public Integers $id;
}
