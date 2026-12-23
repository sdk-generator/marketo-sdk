<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\TokenDTO;
use \TypedArray\TypedCollection;

final class TokenResponseTokens extends TypedCollection
{
    protected TokenDTO $type;
}
