<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ContentWaveErrorDTO;
use \TypedArray\TypedCollection;

final class ErrorResponseErrors extends TypedCollection
{
    protected ContentWaveErrorDTO $type;
}
