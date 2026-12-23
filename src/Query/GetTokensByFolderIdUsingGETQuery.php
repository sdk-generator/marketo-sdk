<?php
declare(strict_types=1);

namespace MarketoSDK\Query;

use \MarketoSDK\Enums\FolderType;
use \SDKRuntime\Request\QueryParams;

final class GetTokensByFolderIdUsingGETQuery extends QueryParams
{
    public FolderType $folderType;
}
