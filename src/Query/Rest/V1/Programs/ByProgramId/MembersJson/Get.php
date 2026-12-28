<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\V1\Programs\ByProgramId\MembersJson;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $batchSize;

    public string $endAt;

    public Strings $fields;

    #[Required]
    public string $filterType;

    #[Required]
    public Strings $filterValues;

    public string $nextPageToken;

    public string $startAt;
}
