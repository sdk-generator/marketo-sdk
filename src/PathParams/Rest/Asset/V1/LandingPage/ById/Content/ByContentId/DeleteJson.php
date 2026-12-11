<?php

declare(strict_types=1);

namespace MarketoSDK\PathParams\Rest\Asset\V1\LandingPage\ById\Content\ByContentId;

final class DeleteJson extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'contentId',
        'id',
    ];

    protected const array VALIDATION = [
        'id' => [
            'format' => 'int32',
        ],
    ];

    public string $contentId;
    public int $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }

    public function __construct(string $contentId, int $id)
    {
        $this->contentId = $contentId;
        $this->id = $id;
        $this->validateLevel('request');
    }
}
