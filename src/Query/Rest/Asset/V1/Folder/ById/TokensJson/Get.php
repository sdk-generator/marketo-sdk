<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V1\Folder\ById\TokensJson;

use \MarketoSDK\Enums\CreateTokenRequestFolderType;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public CreateTokenRequestFolderType $folderType;
}
