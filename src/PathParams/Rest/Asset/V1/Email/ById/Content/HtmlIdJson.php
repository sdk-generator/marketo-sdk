<?php

declare(strict_types=1);

namespace MarketoSDK\PathParams\Rest\Asset\V1\Email\ById\Content;

final class HtmlIdJson extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'htmlId',
        'id',
    ];

    protected const array VALIDATION = [
        'id' => [
            'format' => 'int32',
        ],
    ];

    public string $htmlId;
    public int $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }

    public function __construct(string $htmlId, int $id)
    {
        $this->htmlId = $htmlId;
        $this->id = $id;
        $this->validateLevel('request');
    }
}
