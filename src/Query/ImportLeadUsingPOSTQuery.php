<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Format;
use \SDKRuntime\Attributes\{Format as Format2, Required};
use \SDKRuntime\Request\QueryParams;

final class ImportLeadUsingPOSTQuery extends QueryParams
{
    #[Required]
    public Format $format;

    #[Format2('int32')]
    public int $listId;

    public string $lookupField;

    public string $partitionName;
}
