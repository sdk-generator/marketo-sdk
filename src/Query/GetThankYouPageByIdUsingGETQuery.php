<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\Form\ById\ThankYouPageJson\Get\QueryStatus;
use \SDKRuntime\Request\QueryParams;

final class GetThankYouPageByIdUsingGETQuery extends QueryParams
{
    public QueryStatus $status;
}
