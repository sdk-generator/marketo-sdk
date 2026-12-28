<?php
declare(strict_types=1);

namespace MarketoSDK\Query\Rest\Asset\V2\Fragment\Filter;

use \MarketoSDK\Collections\Strings;
use \MarketoSDK\Enums\CreateTokenRequestFolderType;
use \MarketoSDK\Enums\Rest\Asset\V2\Fragment\Filter\Get\QuerySortOrder;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $access_token;

    public string $createdAtEnd;

    public string $createdAtStart;

    public string $folderId;

    public CreateTokenRequestFolderType $folderType;

    public string $fragmentType;

    public bool $includeArchived;

    public bool $isCreatedByMe;

    public bool $isModifiedByMe;

    public string $isValueNonNullable;

    public string $modifiedAtEnd;

    public string $modifiedAtStart;

    public string $name;

    #[Format('int32')]
    public int $pageIndex;

    #[Format('int32')]
    public int $pageSize;

    public string $scriptEngine;

    public string $sortKey;

    public QuerySortOrder $sortOrder;

    public Strings $status;

    #[Required]
    public string $workspaceId;
}
