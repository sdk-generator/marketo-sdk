<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\LandingPageTemplate\ById\ContentJson;

use \MarketoSDK\Enums\EmailTemplateContentResponseStatus;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public EmailTemplateContentResponseStatus $status;
}
