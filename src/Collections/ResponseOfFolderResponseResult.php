<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\FolderResponse;
use \TypedArray\TypedCollection;

final class ResponseOfFolderResponseResult extends TypedCollection
{
    protected FolderResponse $type;
}
