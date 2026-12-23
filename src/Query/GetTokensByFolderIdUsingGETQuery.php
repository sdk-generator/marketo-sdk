<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\Rest\Asset\V1\Folder\ById\TokensJson\Get\QueryFolderType;
use \SDKRuntime\Request\QueryParams;

final class GetTokensByFolderIdUsingGETQuery extends QueryParams
{
    public QueryFolderType $folderType;
}
