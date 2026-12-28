<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ChannelProgression;
use \TypedArray\TypedCollection;

final class ChannelProgressionArray extends TypedCollection
{
    protected ChannelProgression $type;
}
