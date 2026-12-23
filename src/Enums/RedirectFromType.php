<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum RedirectFromType: string
{
    case LandingPageId = 'landingPageId';
    case Path = 'path';
}
