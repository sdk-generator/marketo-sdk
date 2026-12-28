<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\Email\ById\FullContentJson;

use \MarketoSDK\Enums\EmailTemplateContentResponseStatus;
use \MarketoSDK\Enums\Rest\Asset\V1\Email\ById\FullContentJson\Get\QueryType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $leadId;

    public EmailTemplateContentResponseStatus $status;

    public QueryType $type;
}
