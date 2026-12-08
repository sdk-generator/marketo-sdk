<?php

declare(strict_types=1);

namespace MarketoSDK\Headers\Rest\Asset\V2\Emailtemplate\Bulk\Delete;

final class Post extends \SDKGenerator\Runtime\Headers
{
    public const array REQUIRED_FIELDS = [
        'xAppType',
    ];
    public const array OPERATION_FIELDS = [
        'header' => [
            'x-app-type' => 'xAppType',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'x-app-type' => 'xAppType',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'xAppType' => 'x-app-type',
    ];

    public string $xAppType;

    public function __construct(string $xAppType)
    {
        $this->xAppType = $xAppType;
        $this->validateLevel('request');
    }
}
