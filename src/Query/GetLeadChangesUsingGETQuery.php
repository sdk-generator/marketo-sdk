<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Collections\{Integers, Strings};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class GetLeadChangesUsingGETQuery extends QueryParams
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
