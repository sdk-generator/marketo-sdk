<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\ActivitiesJson;

use \MarketoSDK\Collections\Integers;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public Integers $activityTypeIds;

    public Integers $assetIds;

    #[Format('int32')]
    public int $batchSize;

    public Integers $leadIds;

    #[Format('int32')]
    public int $listId;

    #[Required]
    public string $nextPageToken;
}
