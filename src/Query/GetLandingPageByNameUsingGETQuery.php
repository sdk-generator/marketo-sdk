<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Status4;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class GetLandingPageByNameUsingGETQuery extends QueryParams
{
    #[Format('int32')]
    public int $maxReturn;

    #[Required]
    public string $name;

    #[Format('int32')]
    public int $offset;

    public Status4 $status;
}
