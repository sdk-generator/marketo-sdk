<?php

declare(strict_types=1);

namespace MarketoSDK\Params\Query\Bulk\V1\Customobjects\ByApiName\ExportJson;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'batchSize' => 'batchSize',
            'nextPageToken' => 'nextPageToken',
            'status' => 'status',
        ],
    ];

    protected const array SERIALIZATION = [
        'status' => 'multi',
    ];

    protected const array VALIDATION = [
        'batchSize' => [
            'format' => 'int32',
        ],
        'status' => [
            'jsonSchema' => '{"enum":["cancelled","completed","created","failed","processing","queued"]}',
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public ?int $batchSize {
        set {
            $this->assigning('batchSize', $value);
            $this->batchSize = $value;
        }
    }
    public ?string $nextPageToken;
    /** @var list<string>|null */
    public ?array $status;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $status
     */
    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $batchSize = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $nextPageToken = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($batchSize !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->batchSize = $batchSize;
        }
        if ($nextPageToken !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->nextPageToken = $nextPageToken;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
