<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SnippetContentResponse;
use \TypedArray\TypedCollection;

final class SnippetContentResponseArray extends TypedCollection
{
    protected SnippetContentResponse $type;
}
