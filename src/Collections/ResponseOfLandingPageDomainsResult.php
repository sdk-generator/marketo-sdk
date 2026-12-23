<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\LandingPageDomain;
use \TypedArray\TypedCollection;

final class ResponseOfLandingPageDomainsResult extends TypedCollection
{
    protected LandingPageDomain $type;
}
