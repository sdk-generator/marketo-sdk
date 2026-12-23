<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\SnippetResponse;
use \TypedArray\TypedCollection;

final class ResponseOfSnippetResponseResult extends TypedCollection
{
    protected SnippetResponse $type;
}
