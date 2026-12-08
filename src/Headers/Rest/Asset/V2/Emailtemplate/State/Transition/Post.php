<?php

declare(strict_types=1);

namespace MarketoSDK\Headers\Rest\Asset\V2\Emailtemplate\State\Transition;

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

    public \MarketoSDK\Enums\Rest\Asset\V2\Emailtemplate\State\Transition\Post\Header\AppTypeEnum $xAppType;

    public function __construct(\MarketoSDK\Enums\Rest\Asset\V2\Emailtemplate\State\Transition\Post\Header\AppTypeEnum $xAppType)
    {
        $this->xAppType = $xAppType;
        $this->validateLevel('request');
    }
}
