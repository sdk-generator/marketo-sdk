<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\ListsJson;

use \MarketoSDK\Collections\{Integers, Strings};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $batchSize;

    public Integers $id;

    public Strings $name;

    public string $nextPageToken;

    public Strings $programName;

    public Strings $workspaceName;
}
