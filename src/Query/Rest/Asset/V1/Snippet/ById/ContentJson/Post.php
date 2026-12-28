<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\Snippet\ById\ContentJson;

use \MarketoSDK\Enums\Rest\Asset\V1\Snippet\ById\ContentJson\Post\QueryType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    #[Required]
    public string $content;

    #[Required]
    public QueryType $type;
}
