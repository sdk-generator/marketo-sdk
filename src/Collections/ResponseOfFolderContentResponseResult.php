<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\FolderContentResponse;
use \TypedArray\TypedCollection;

final class ResponseOfFolderContentResponseResult extends TypedCollection
{
    protected FolderContentResponse $type;
}
