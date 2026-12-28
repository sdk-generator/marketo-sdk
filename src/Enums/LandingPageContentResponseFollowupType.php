<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum LandingPageContentResponseFollowupType: string
{
    case FormDefined = 'formDefined';
    case Lp = 'lp';
    case Url = 'url';
}
