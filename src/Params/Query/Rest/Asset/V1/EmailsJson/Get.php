<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Rest\Asset\V1\EmailsJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array VALIDATION = [
        'maxReturn' => [
            'format' => 'int32',
        ],
        'offset' => [
            'format' => 'int32',
        ],
    ];

    public ?string $earliestUpdatedAt;
    public ?string $folder;
    public ?string $latestUpdatedAt;
    public ?int $maxReturn {
        set {
            $this->assigning('maxReturn', $value);
            $this->maxReturn = $value;
        }
    }
    public ?int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
    public ?\MarketoSDK\Enums\Status\ContentResponseEnum $status;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $earliestUpdatedAt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $folder = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $latestUpdatedAt = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $maxReturn = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, \MarketoSDK\Enums\Status\ContentResponseEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($earliestUpdatedAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->earliestUpdatedAt = $earliestUpdatedAt;
        }
        if ($folder !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->folder = $folder;
        }
        if ($latestUpdatedAt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->latestUpdatedAt = $latestUpdatedAt;
        }
        if ($maxReturn !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->maxReturn = $maxReturn;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
