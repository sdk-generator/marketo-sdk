<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\ChannelProgression;
use \TypedArray\TypedCollection;

final class ChannelResponseProgressionStatuses extends TypedCollection
{
    protected ChannelProgression $type;
}
