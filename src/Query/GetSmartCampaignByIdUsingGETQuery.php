<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetSmartCampaignByIdUsingGETQuery extends QueryParams
{
    public bool $includeFlowSteps;
}
