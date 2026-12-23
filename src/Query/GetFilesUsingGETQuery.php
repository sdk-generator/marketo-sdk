<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetFilesUsingGETQuery extends QueryParams
{
    public string $folder;

    #[Format('int32')]
    public int $maxReturn;

    #[Format('int32')]
    public int $offset;
}
