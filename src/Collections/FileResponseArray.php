<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\FileResponse;
use \TypedArray\TypedCollection;

final class FileResponseArray extends TypedCollection
{
    protected FileResponse $type;
}
