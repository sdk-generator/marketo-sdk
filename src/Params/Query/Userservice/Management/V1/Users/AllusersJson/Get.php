<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Userservice\Management\V1\Users\AllusersJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'includeRoleWorkspace' => 'includeRoleWorkspace',
            'pageOffset' => 'pageOffset',
            'pageSize' => 'pageSize',
        ],
    ];

    protected const array VALIDATION = [
        'pageOffset' => [
            'format' => 'int32',
        ],
        'pageSize' => [
            'format' => 'int32',
        ],
    ];

    public ?bool $includeRoleWorkspace;
    public ?int $pageOffset {
        set {
            $this->assigning('pageOffset', $value);
            $this->pageOffset = $value;
        }
    }
    public ?int $pageSize {
        set {
            $this->assigning('pageSize', $value);
            $this->pageSize = $value;
        }
    }

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $includeRoleWorkspace = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $pageOffset = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $pageSize = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($includeRoleWorkspace !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->includeRoleWorkspace = $includeRoleWorkspace;
        }
        if ($pageOffset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->pageOffset = $pageOffset;
        }
        if ($pageSize !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->pageSize = $pageSize;
        }
        $this->validateLevel('request');
    }
}
