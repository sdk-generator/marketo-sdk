<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\ChannelResponse;
use \TypedArray\TypedCollection;

final class ResponseOfChannelResponseResult extends TypedCollection
{
    protected ChannelResponse $type;
}
