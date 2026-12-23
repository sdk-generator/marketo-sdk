<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\BrowseAllPrograms;
use \TypedArray\TypedCollection;

final class ResponseOfBrowseAllProgramsResult extends TypedCollection
{
    protected BrowseAllPrograms $type;
}
