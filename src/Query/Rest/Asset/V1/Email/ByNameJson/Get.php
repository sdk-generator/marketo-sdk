<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\Email\ByNameJson;

use \MarketoSDK\Enums\EmailTemplateContentResponseStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $folder;

    #[Required]
    public string $name;

    public EmailTemplateContentResponseStatus $status;
}
