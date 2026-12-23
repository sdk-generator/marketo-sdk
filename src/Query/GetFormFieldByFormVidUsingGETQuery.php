<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\Form\ById\FieldsJson\Get\QueryStatus;
use \SDKRuntime\Request\QueryParams;

final class GetFormFieldByFormVidUsingGETQuery extends QueryParams
{
    public QueryStatus $status;
}
