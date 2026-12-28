<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Bulk\V1\Activities\ExportJson;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $batchSize;

    public string $nextPageToken;

    public Strings $status;
}
