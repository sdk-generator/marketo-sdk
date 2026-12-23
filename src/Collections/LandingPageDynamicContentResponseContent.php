<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SegmentContent;
use \TypedArray\TypedCollection;

final class LandingPageDynamicContentResponseContent extends TypedCollection
{
    protected SegmentContent $type;
}
