<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\LandingPageTemplatesJson;

use \MarketoSDK\Enums\EmailTemplateContentResponseStatus;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $folder;

    #[Format('int32')]
    public int $maxReturn;

    #[Format('int32')]
    public int $offset;

    public EmailTemplateContentResponseStatus $status;
}
