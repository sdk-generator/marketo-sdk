<?php

declare(strict_types=1);

namespace MarketoSDK\PathParams\Rest\Asset\V1\Snippet\ById\DynamicContent;

final class SegmentIdJson extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'segmentId',
    ];

    protected const array VALIDATION = [
        'id' => [
            'format' => 'int32',
        ],
        'segmentId' => [
            'format' => 'int32',
        ],
    ];

    public int $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    public int $segmentId {
        set {
            $this->assigning('segmentId', $value);
            $this->segmentId = $value;
        }
    }

    public function __construct(int $id, int $segmentId)
    {
        $this->id = $id;
        $this->segmentId = $segmentId;
        $this->validateLevel('request');
    }
}
