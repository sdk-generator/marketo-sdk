<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\V1\Campaigns;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class CampaignIdJson extends UriParams
{
    #[Format('int32')]
    public int $campaignId;
}
