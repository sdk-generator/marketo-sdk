<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetLandingPageRedirectRulesUsingGETQuery extends QueryParams
{
    public string $earliestUpdatedAt;

    public string $latestUpdatedAt;

    #[Format('int32')]
    public int $maxReturn;

    #[Format('int32')]
    public int $offset;

    public string $redirectToPath;

    public string $redirectTolandingPageId;
}
