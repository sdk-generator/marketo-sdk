<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\V1\Campaigns\ByCampaignId;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class ScheduleJson extends UriParams
{
    #[Format('int32')]
    public int $campaignId;
}
