<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * Follow-up behavior of a form. Only available for form-type content sections. Defaults to form defined behavior.
 *
 * Used by:
 * - LandingPageContentResponse.FollowupType
 */
enum FollowupTypeEnum: string
{
    case FormDefined = 'formDefined';
    case Lp = 'lp';
    case Url = 'url';
}
