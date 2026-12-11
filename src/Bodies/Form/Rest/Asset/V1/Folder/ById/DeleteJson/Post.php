<?php

declare(strict_types=1);

namespace MarketoSDK\Bodies\Form\Rest\Asset\V1\Folder\ById\DeleteJson;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * type
     */
    public \MarketoSDK\Enums\FolderType\TokenRequestEnum $type;
}
