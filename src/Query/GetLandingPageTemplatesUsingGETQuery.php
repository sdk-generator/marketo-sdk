<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\LandingPageTemplatesJson\Get\QueryStatus;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetLandingPageTemplatesUsingGETQuery extends QueryParams
{
    public string $folder;

    #[Format('int32')]
    public int $maxReturn;

    #[Format('int32')]
    public int $offset;

    public QueryStatus $status;
}
