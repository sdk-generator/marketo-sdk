<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\LandingPageResponse;
use \TypedArray\TypedCollection;

final class ResponseOfLandingPageResponseResult extends TypedCollection
{
    protected LandingPageResponse $type;
}
