<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\Lists\ByListId\LeadsJson;

use \MarketoSDK\Collections\Integers;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    #[Required]
    public Integers $id;
}
