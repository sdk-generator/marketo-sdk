<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\FolderContentResponse;
use \TypedArray\TypedCollection;

final class ResponseOfFolderContentResponseResult extends TypedCollection
{
    protected FolderContentResponse $type;
}
