<?php
declare(strict_types=1);

namespace MarketoSDK\Collections\ResponseOfAutoSuggestValue;

use \MarketoSDK\Collections\AutoSuggestValueArray;
use \TypedArray\TypedCollection;

final class Result extends TypedCollection
{
    protected AutoSuggestValueArray $type;
}
