<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\TokenResponse;
use \TypedArray\TypedCollection;

final class ResponseOfTokenResponseResult extends TypedCollection
{
    protected TokenResponse $type;
}
