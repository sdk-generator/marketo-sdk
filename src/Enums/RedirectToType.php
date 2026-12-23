<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum RedirectToType: string
{
    case LandingPageId = 'landingPageId';
    case Url = 'url';
}
