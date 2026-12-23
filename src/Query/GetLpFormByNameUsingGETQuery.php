<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Status4;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetLpFormByNameUsingGETQuery extends QueryParams
{
    public string $folder;

    #[Required]
    public string $name;

    public Status4 $status;
}
