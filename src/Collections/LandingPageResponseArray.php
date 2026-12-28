<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\LandingPageResponse;
use \TypedArray\TypedCollection;

final class LandingPageResponseArray extends TypedCollection
{
    protected LandingPageResponse $type;
}
