<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\LandingPageRedirectRule;
use \TypedArray\TypedCollection;

final class ResponseOfLandingPageRedirectRulesResult extends TypedCollection
{
    protected LandingPageRedirectRule $type;
}
