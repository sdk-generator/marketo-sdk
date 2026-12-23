<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetSmartCampaignByNameUsingGETQuery extends QueryParams
{
    public bool $includeFlowSteps;

    #[Required]
    public string $name;
}
