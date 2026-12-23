<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Format;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ImportCustomObjectUsingPOSTQuery extends QueryParams
{
    #[Required]
    public Format $format;
}
