<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetAllSmartCampaignsGETQuery extends QueryParams
{
    public string $earliestUpdatedAt;

    public string $folder;

    public bool $isActive;

    public string $latestUpdatedAt;

    #[Format('int32')]
    public int $maxReturn;

    #[Format('int32')]
    public int $offset;
}
