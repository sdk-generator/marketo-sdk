<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V2\Fragment\Filter;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'access_token',
        'workspaceId',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'access_token' => 'access_token',
            'createdAtEnd' => 'createdAtEnd',
            'createdAtStart' => 'createdAtStart',
            'folderId' => 'folderId',
            'folderType' => 'folderType',
            'fragmentType' => 'fragmentType',
            'includeArchived' => 'includeArchived',
            'isCreatedByMe' => 'isCreatedByMe',
            'isModifiedByMe' => 'isModifiedByMe',
            'isValueNonNullable' => 'isValueNonNullable',
            'modifiedAtEnd' => 'modifiedAtEnd',
            'modifiedAtStart' => 'modifiedAtStart',
            'name' => 'name',
            'pageIndex' => 'pageIndex',
            'pageSize' => 'pageSize',
            'scriptEngine' => 'scriptEngine',
            'sortKey' => 'sortKey',
            'sortOrder' => 'sortOrder',
            'status' => 'status',
            'workspaceId' => 'workspaceId',
        ],
    ];

    protected const array SERIALIZATION = [
        'status' => 'multi',
    ];

    protected const array VALIDATION = [
        'pageIndex' => [
            'format' => 'int32',
        ],
        'pageSize' => [
            'format' => 'int32',
        ],
        'status' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public string $access_token;
    public ?string $createdAtEnd;
    public ?string $createdAtStart;
    public ?string $folderId;
    public ?\MarketoSDK\Enums\Rest\Asset\V2\Fragment\Filter\Get\Query\FolderTypeEnum $folderType;
    public ?string $fragmentType;
    public ?bool $includeArchived;
    public ?bool $isCreatedByMe;
    public ?bool $isModifiedByMe;
    public ?string $isValueNonNullable;
    public ?string $modifiedAtEnd;
    public ?string $modifiedAtStart;
    public ?string $name;
    public ?int $pageIndex {
        set {
            $this->assigning('pageIndex', $value);
            $this->pageIndex = $value;
        }
    }
    public ?int $pageSize {
        set {
            $this->assigning('pageSize', $value);
            $this->pageSize = $value;
        }
    }
    public ?string $scriptEngine;
    public ?string $sortKey;
    public ?\MarketoSDK\Enums\Rest\Asset\V2\Fragment\Filter\Get\Query\SortOrderEnum $sortOrder;
    /** @var list<string>|null */
    public ?array $status;
    public string $workspaceId;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $status
     */
    public function __construct(string $access_token, string $workspaceId, string|null|\SDKGenerator\Runtime\Omitted $createdAtEnd = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $createdAtStart = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $folderId = \SDKGenerator\Runtime\Omitted::Value, \MarketoSDK\Enums\Rest\Asset\V2\Fragment\Filter\Get\Query\FolderTypeEnum|null|\SDKGenerator\Runtime\Omitted $folderType = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $fragmentType = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $includeArchived = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $isCreatedByMe = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $isModifiedByMe = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $isValueNonNullable = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $modifiedAtEnd = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $modifiedAtStart = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $pageIndex = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $pageSize = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $scriptEngine = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sortKey = \SDKGenerator\Runtime\Omitted::Value, \MarketoSDK\Enums\Rest\Asset\V2\Fragment\Filter\Get\Query\SortOrderEnum|null|\SDKGenerator\Runtime\Omitted $sortOrder = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->access_token = $access_token;
        if ($createdAtEnd !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->createdAtEnd = $createdAtEnd;
        }
        if ($createdAtStart !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->createdAtStart = $createdAtStart;
        }
        if ($folderId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->folderId = $folderId;
        }
        if ($folderType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->folderType = $folderType;
        }
        if ($fragmentType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->fragmentType = $fragmentType;
        }
        if ($includeArchived !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->includeArchived = $includeArchived;
        }
        if ($isCreatedByMe !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->isCreatedByMe = $isCreatedByMe;
        }
        if ($isModifiedByMe !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->isModifiedByMe = $isModifiedByMe;
        }
        if ($isValueNonNullable !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->isValueNonNullable = $isValueNonNullable;
        }
        if ($modifiedAtEnd !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->modifiedAtEnd = $modifiedAtEnd;
        }
        if ($modifiedAtStart !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->modifiedAtStart = $modifiedAtStart;
        }
        if ($name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name = $name;
        }
        if ($pageIndex !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->pageIndex = $pageIndex;
        }
        if ($pageSize !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->pageSize = $pageSize;
        }
        if ($scriptEngine !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->scriptEngine = $scriptEngine;
        }
        if ($sortKey !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sortKey = $sortKey;
        }
        if ($sortOrder !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sortOrder = $sortOrder;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->workspaceId = $workspaceId;
        $this->validateLevel('request');
    }
}
