<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\Leads\ByLeadId\SmartCampaignMembershipJson;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $batchSize;

    public string $earliestUpdatedAt;

    public string $latestUpdatedAt;

    public string $nextPageToken;
}
