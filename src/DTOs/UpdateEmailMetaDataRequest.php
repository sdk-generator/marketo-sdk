<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateEmailMetaDataRequest extends DTO
{
    public bool $autoCopyToText;

    public string $description;

    public string $name;

    public bool $operational;

    public string $preHeader;

    public bool $published;

    public bool $textOnly;

    public bool $webView;
}
