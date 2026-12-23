<?php
declare(strict_types=1);

namespace MarketoSDK\Enums\Rest\Asset\V1\Email\ById\DynamicContent\ContentIdJson\Get;

enum QueryStatus: string
{
    case Approved = 'approved';
    case Draft = 'draft';
}
