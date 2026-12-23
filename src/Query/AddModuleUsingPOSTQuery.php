<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class AddModuleUsingPOSTQuery extends QueryParams
{
    #[Required, Format('int32')]
    public int $index;

    #[Required]
    public string $name;
}
