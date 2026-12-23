<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum FollowupType: string
{
    case FormDefined = 'formDefined';
    case Lp = 'lp';
    case Url = 'url';
}
