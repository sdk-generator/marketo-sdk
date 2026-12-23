<?php
declare(strict_types=1);

namespace MarketoSDK\Enums\Rest\Asset\V1\SnippetsJson\Get;

enum QueryStatus: string
{
    case Approved = 'approved';
    case Draft = 'draft';
}
