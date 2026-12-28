<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\Leads\DeleteJson;

use \MarketoSDK\Collections\Integers;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public Integers $id;
}
