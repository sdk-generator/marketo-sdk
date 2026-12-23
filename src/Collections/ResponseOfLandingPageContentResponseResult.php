<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\LandingPageContentResponse;
use \TypedArray\TypedCollection;

final class ResponseOfLandingPageContentResponseResult extends TypedCollection
{
    protected LandingPageContentResponse $type;
}
