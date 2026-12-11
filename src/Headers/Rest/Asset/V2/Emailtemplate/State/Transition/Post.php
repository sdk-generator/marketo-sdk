<?php

declare(strict_types=1);

namespace MarketoSDK\Headers\Rest\Asset\V2\Emailtemplate\State\Transition;

final class Post extends \SDKGenerator\Runtime\Headers
{
    public const array REQUIRED_FIELDS = [
        'xAppType',
    ];

    #[\SDKGenerator\Runtime\Wire('x-app-type')]
    public \MarketoSDK\Enums\XAppTypeEnum $xAppType;

    public function __construct(\MarketoSDK\Enums\XAppTypeEnum $xAppType)
    {
        $this->xAppType = $xAppType;
        $this->validateLevel('request');
    }
}
