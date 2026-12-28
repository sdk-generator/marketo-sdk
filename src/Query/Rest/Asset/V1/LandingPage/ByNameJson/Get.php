<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\LandingPage\ByNameJson;

use \MarketoSDK\Enums\EmailTemplateContentResponseStatus;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $maxReturn;

    #[Required]
    public string $name;

    #[Format('int32')]
    public int $offset;

    public EmailTemplateContentResponseStatus $status;
}
