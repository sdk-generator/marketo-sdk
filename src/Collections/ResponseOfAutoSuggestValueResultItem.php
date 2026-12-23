<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTO\AutoSuggestValue;
use \TypedArray\TypedCollection;

final class ResponseOfAutoSuggestValueResultItem extends TypedCollection
{
    protected AutoSuggestValue $type;
}
