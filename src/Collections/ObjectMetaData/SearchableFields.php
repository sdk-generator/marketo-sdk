<?php
declare(strict_types=1);

namespace MarketoSDK\Collections\ObjectMetaData;

use \MarketoSDK\Collections\Strings;
use \TypedArray\TypedCollection;

final class SearchableFields extends TypedCollection
{
    protected Strings $type;
}
