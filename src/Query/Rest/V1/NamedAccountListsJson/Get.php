<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\NamedAccountListsJson;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $batchSize;

    #[Required]
    public string $filterType;

    #[Required]
    public Strings $filterValues;

    public string $nextPageToken;
}
