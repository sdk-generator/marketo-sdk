<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\ExportResponse;
use \TypedArray\TypedCollection;

final class ResponseOfExportResponseWithTokenResult extends TypedCollection
{
    protected ExportResponse $type;
}
