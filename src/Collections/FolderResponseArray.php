<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\FolderResponse;
use \TypedArray\TypedCollection;

final class FolderResponseArray extends TypedCollection
{
    protected FolderResponse $type;
}
