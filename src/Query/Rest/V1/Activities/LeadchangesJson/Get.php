<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\Activities\LeadchangesJson;

use \MarketoSDK\Collections\{Integers, Strings};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $batchSize;

    #[Required]
    public Strings $fields;

    public Integers $leadIds;

    #[Format('int32')]
    public int $listId;

    #[Required]
    public string $nextPageToken;
}
