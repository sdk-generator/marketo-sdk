<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Type5;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetFolderByIdUsingGETQuery extends QueryParams
{
    #[Required]
    public Type5 $type;
}
