<?php
declare(strict_types=1);

namespace MarketoSDK\Enums\Rest\Asset\V1\Snippet\ById\DynamicContentJson\Get;

enum QueryStatus: string
{
    case Approved = 'approved';
    case Draft = 'draft';
}
