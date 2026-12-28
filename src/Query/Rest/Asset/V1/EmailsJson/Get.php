<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\EmailsJson;

use \MarketoSDK\Enums\EmailTemplateContentResponseStatus;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $earliestUpdatedAt;

    public string $folder;

    public string $latestUpdatedAt;

    #[Format('int32')]
    public int $maxReturn;

    #[Format('int32')]
    public int $offset;

    public EmailTemplateContentResponseStatus $status;
}
