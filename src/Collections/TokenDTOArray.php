<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\TokenDTO;
use \TypedArray\TypedCollection;

final class TokenDTOArray extends TypedCollection
{
    protected TokenDTO $type;
}
